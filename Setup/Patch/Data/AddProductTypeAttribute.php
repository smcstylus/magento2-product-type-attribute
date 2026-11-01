<?php
/**
 * SMCstylus_ProductTypeAttribute – AddProductTypeAttribute Patch.
 *
 * Creates the `product_type` product attribute (a select with the
 * merchandising types Flat, Corner, Sample, Grout, Glue, Protection,
 * Toolkit), adds it to every product attribute set and gives every
 * existing product the default type, Flat, when it has none.
 *
 * The attribute is optional: making it required would reject every
 * import or API call that creates a product without it.
 *
 * Safe to run on a store that already has the attribute: missing
 * options are added, existing values are left as they are.
 *
 * Uninstall removes the attribute only when this patch created it: the
 * created attribute's id is kept in core_config_data, so a store's own
 * `product_type` (one that existed before) is never deleted.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-product-type-attribute
 */

declare(strict_types=1);

namespace SMCstylus\ProductTypeAttribute\Setup\Patch\Data;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Model\Product;
use Magento\Eav\Api\AttributeRepositoryInterface;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Set\CollectionFactory as AttributeSetCollectionFactory;
use Magento\Eav\Setup\EavSetup;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\EntityManager\MetadataPool;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\Patch\PatchRevertableInterface;
use Psr\Log\LoggerInterface;
use SMCstylus\MainCore\Logger\LoggerManager;

class AddProductTypeAttribute implements DataPatchInterface, PatchRevertableInterface
{
    public const ATTRIBUTE_CODE = 'product_type';
    public const DEFAULT_OPTION = 'Flat';
    public const OPTIONS = ['Flat', 'Corner', 'Sample', 'Grout', 'Glue', 'Protection', 'Toolkit'];
    public const CREATED_FLAG_PATH = 'smcstylus_producttypeattribute/setup/created_attribute_id';

    private ModuleDataSetupInterface $moduleDataSetup;
    private EavSetupFactory $eavSetupFactory;
    private AttributeRepositoryInterface $attributeRepository;
    private AttributeSetCollectionFactory $setCollectionFactory;
    private MetadataPool $metadataPool;
    private LoggerInterface $logger;

    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        EavSetupFactory $eavSetupFactory,
        AttributeRepositoryInterface $attributeRepository,
        AttributeSetCollectionFactory $setCollectionFactory,
        MetadataPool $metadataPool,
        LoggerManager $loggerManager
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->eavSetupFactory = $eavSetupFactory;
        $this->attributeRepository = $attributeRepository;
        $this->setCollectionFactory = $setCollectionFactory;
        $this->metadataPool = $metadataPool;
        // var/log/smcstylus_producttypeattribute.log
        $this->logger = $loggerManager->getForModule('SMCstylus_ProductTypeAttribute');
    }

    public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();
        $eav = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);

        $attributeId = $this->ensureAttribute($eav);
        $defaultOptionId = $this->defaultOptionId();
        if ($defaultOptionId !== null) {
            $eav->updateAttribute(Product::ENTITY, self::ATTRIBUTE_CODE, 'default_value', $defaultOptionId);
        }

        $this->addToAttributeSets($eav);

        if ($defaultOptionId !== null) {
            $this->fillMissingValues($attributeId, $defaultOptionId);
        }

        $this->moduleDataSetup->getConnection()->endSetup();

        return $this;
    }

    /**
     * Create the attribute, or add the options an existing one lacks.
     */
    private function ensureAttribute(EavSetup $eav): int
    {
        $attributeId = (int)$eav->getAttributeId(Product::ENTITY, self::ATTRIBUTE_CODE);
        if ($attributeId === 0) {
            $eav->addAttribute(Product::ENTITY, self::ATTRIBUTE_CODE, [
                'type' => 'int',
                'label' => 'Product Type',
                'input' => 'select',
                'required' => false,
                'user_defined' => true,
                'visible' => true,
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible_on_front' => false,
                'is_html_allowed_on_front' => false,
                'is_comparable' => false,
                'is_filterable' => false,
                'is_filterable_in_search' => false,
                'used_in_product_listing' => false,
                'unique' => false,
                'apply_to' => '',
                'option' => ['values' => self::OPTIONS],
            ]);

            $attributeId = (int)$eav->getAttributeId(Product::ENTITY, self::ATTRIBUTE_CODE);
            $this->moduleDataSetup->getConnection()->insertOnDuplicate(
                $this->moduleDataSetup->getTable('core_config_data'),
                ['scope' => 'default', 'scope_id' => 0, 'path' => self::CREATED_FLAG_PATH, 'value' => (string)$attributeId],
                ['value']
            );

            return $attributeId;
        }

        $existing = array_map(
            static fn ($option): string => strtolower(trim((string)$option->getLabel())),
            $this->attributeRepository->get(Product::ENTITY, self::ATTRIBUTE_CODE)->getOptions() ?: []
        );
        $missing = array_values(array_filter(
            self::OPTIONS,
            static fn (string $label): bool => !in_array(strtolower($label), $existing, true)
        ));
        if ($missing) {
            $eav->addAttributeOption(['attribute_id' => $attributeId, 'values' => $missing]);
        }

        return $attributeId;
    }

    private function defaultOptionId(): ?int
    {
        foreach ($this->attributeRepository->get(Product::ENTITY, self::ATTRIBUTE_CODE)->getOptions() ?: [] as $option) {
            if (strcasecmp(trim((string)$option->getLabel()), self::DEFAULT_OPTION) === 0 && $option->getValue()) {
                return (int)$option->getValue();
            }
        }

        $this->logger->warning('Option "' . self::DEFAULT_OPTION . '" not found; no default applied.');

        return null;
    }

    /**
     * Put the attribute in each set's "General" group, or its default group
     * when a set has none. A set that refuses it is logged and skipped.
     */
    private function addToAttributeSets(EavSetup $eav): void
    {
        $sets = $this->setCollectionFactory->create()->setEntityTypeFilter($eav->getEntityTypeId(Product::ENTITY));

        foreach ($sets as $set) {
            $setId = (int)$set->getAttributeSetId();
            try {
                $groupId = $eav->getAttributeGroup(Product::ENTITY, $setId, 'General', 'attribute_group_id')
                    ?: $eav->getDefaultAttributeGroupId(Product::ENTITY, $setId);
                $eav->addAttributeToSet(Product::ENTITY, $setId, $groupId, self::ATTRIBUTE_CODE, 50);
            } catch (\Throwable $e) {
                $this->logger->warning('Not added to attribute set', [
                    'attribute_set_id' => $setId,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    /**
     * Give the default type to every product that has no value: products
     * without a row get one, rows holding NULL are filled in.
     */
    private function fillMissingValues(int $attributeId, int $defaultOptionId): void
    {
        $connection = $this->moduleDataSetup->getConnection();
        $linkField = $this->metadataPool->getMetadata(ProductInterface::class)->getLinkField();
        $productTable = $this->moduleDataSetup->getTable('catalog_product_entity');
        $intTable = $this->moduleDataSetup->getTable('catalog_product_entity_int');

        $connection->update(
            $intTable,
            ['value' => $defaultOptionId],
            ['attribute_id = ?' => $attributeId, 'store_id = ?' => 0, 'value IS NULL']
        );

        $missing = $connection->select()
            ->from(['e' => $productTable], [
                'attribute_id' => new \Zend_Db_Expr((string)$attributeId),
                'store_id' => new \Zend_Db_Expr('0'),
                $linkField => 'e.' . $linkField,
                'value' => new \Zend_Db_Expr((string)$defaultOptionId),
            ])
            ->joinLeft(
                ['v' => $intTable],
                'v.' . $linkField . ' = e.' . $linkField
                    . ' AND v.attribute_id = ' . $attributeId . ' AND v.store_id = 0',
                []
            )
            ->where('v.value_id IS NULL');

        $connection->query(
            $connection->insertFromSelect($missing, $intTable, ['attribute_id', 'store_id', $linkField, 'value'])
        );
    }

    public static function getDependencies(): array
    {
        return [];
    }

    public function getAliases(): array
    {
        return [];
    }

    /**
     * Uninstall: removes the attribute and every product value it holds,
     * but only the attribute this patch created. A `product_type` the store
     * already had (or one recreated since, with another id) is kept.
     */
    public function revert()
    {
        $connection = $this->moduleDataSetup->getConnection();
        $connection->startSetup();
        $configTable = $this->moduleDataSetup->getTable('core_config_data');
        $createdId = (int)$connection->fetchOne(
            $connection->select()->from($configTable, 'value')
                ->where('path = ?', self::CREATED_FLAG_PATH)
                ->where('scope = ?', 'default')
                ->where('scope_id = ?', 0)
        );
        $eav = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);
        $currentId = (int)$eav->getAttributeId(Product::ENTITY, self::ATTRIBUTE_CODE);

        if ($createdId > 0 && $createdId === $currentId) {
            $eav->removeAttribute(Product::ENTITY, self::ATTRIBUTE_CODE);
        } elseif ($currentId > 0) {
            $this->logger->warning('Attribute kept on uninstall: this module did not create it.', [
                'attribute_id' => $currentId,
            ]);
        }
        $connection->delete($configTable, ['path = ?' => self::CREATED_FLAG_PATH]);
        $connection->endSetup();
    }
}
