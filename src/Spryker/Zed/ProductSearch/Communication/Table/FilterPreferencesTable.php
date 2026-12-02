<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductSearch\Communication\Table;

use Orm\Zed\Product\Persistence\Map\SpyProductAttributeKeyTableMap;
use Orm\Zed\ProductSearch\Persistence\Map\SpyProductSearchAttributeTableMap;
use Propel\Runtime\Collection\ObjectCollection;
use Spryker\Zed\Gui\Communication\Table\AbstractTable;
use Spryker\Zed\Gui\Communication\Table\TableConfiguration;
use Spryker\Zed\ProductSearch\Communication\Controller\SearchPreferencesController;
use Spryker\Zed\ProductSearch\Communication\Form\DeleteFilterPreferencesForm;
use Spryker\Zed\ProductSearch\Persistence\ProductSearchQueryContainerInterface;

class FilterPreferencesTable extends AbstractTable
{
    protected const string COL_POSITION = 'position';

    protected const string COL_ATTRIBUTE_KEY = 'attribute_key';

    protected const string COL_FILTER_TYPE = 'filter_type';

    /**
     * @var string
     */
    public const ACTIONS = 'actions';

    /**
     * @var \Spryker\Zed\ProductSearch\Persistence\ProductSearchQueryContainerInterface
     */
    protected $productSearchQueryContainer;

    public function __construct(ProductSearchQueryContainerInterface $productSearchQueryContainer)
    {
        $this->productSearchQueryContainer = $productSearchQueryContainer;
    }

    protected function configure(TableConfiguration $config): TableConfiguration
    {
        $config->setHeader($this->getHeaderFields());
        $config->setSearchable($this->getSearchableFields());
        $config->setSortable($this->getSortableFields());

        $config->addRawColumn(static::ACTIONS);

        return $config;
    }

    /**
     * @return array<string, string>
     */
    protected function getHeaderFields(): array
    {
        return [
            static::COL_POSITION => 'Filter position',
            static::COL_ATTRIBUTE_KEY => 'Attribute key',
            static::COL_FILTER_TYPE => 'Filter type',
            static::ACTIONS => 'Actions',
        ];
    }

    /**
     * @return array<string>
     */
    protected function getSearchableFields(): array
    {
        return [
            SpyProductAttributeKeyTableMap::COL_KEY,
            SpyProductSearchAttributeTableMap::COL_FILTER_TYPE,
        ];
    }

    /**
     * @return array<string>
     */
    protected function getSortableFields(): array
    {
        return [
            static::COL_POSITION,
            static::COL_ATTRIBUTE_KEY,
            static::COL_FILTER_TYPE,
        ];
    }

    /**
     * @return array<array<string, mixed>>
     */
    protected function prepareData(TableConfiguration $config): array
    {
        $result = [];

        $productSearchAttributes = $this->getProductSearchAttributes($config);

        foreach ($productSearchAttributes as $productSearchAttributeEntity) {
            $result[] = [
                static::COL_POSITION => $productSearchAttributeEntity->getPosition(),
                static::COL_ATTRIBUTE_KEY => $productSearchAttributeEntity->getSpyProductAttributeKey()->getKey(),
                static::COL_FILTER_TYPE => $productSearchAttributeEntity->getFilterType(),
                static::ACTIONS => $this->getActions($productSearchAttributeEntity->getIdProductSearchAttribute()),
            ];
        }

        return $result;
    }

    /**
     * @return \Propel\Runtime\Collection\ObjectCollection<\Orm\Zed\ProductSearch\Persistence\SpyProductSearchAttribute>
     */
    protected function getProductSearchAttributes(TableConfiguration $config): ObjectCollection
    {
        $query = $this
            ->productSearchQueryContainer
            ->queryFilterPreferencesTable()
            ->withColumn(SpyProductSearchAttributeTableMap::COL_POSITION, static::COL_POSITION)
            ->withColumn(SpyProductAttributeKeyTableMap::COL_KEY, static::COL_ATTRIBUTE_KEY)
            ->withColumn(SpyProductSearchAttributeTableMap::COL_FILTER_TYPE, static::COL_FILTER_TYPE);

        /** @var \Propel\Runtime\Collection\ObjectCollection<\Orm\Zed\ProductSearch\Persistence\SpyProductSearchAttribute> $productSearchAttributeEntities */
        $productSearchAttributeEntities = $this->runQuery($query, $config, true);

        return $productSearchAttributeEntities;
    }

    /**
     * @param int $idProductSearchAttribute
     */
    protected function getActions($idProductSearchAttribute): string
    {
        $actions = [
            $this->generateEditButton(
                sprintf(
                    '/product-search/filter-preferences/edit?%s=%d',
                    SearchPreferencesController::PARAM_ID,
                    $idProductSearchAttribute,
                ),
                'Edit',
            ),
            $this->generateViewButton(
                sprintf(
                    '/product-search/filter-preferences/view?%s=%d',
                    SearchPreferencesController::PARAM_ID,
                    $idProductSearchAttribute,
                ),
                'View',
            ),
            $this->generateRemoveButton(
                sprintf(
                    '/product-search/filter-preferences/delete?%s=%d',
                    SearchPreferencesController::PARAM_ID,
                    $idProductSearchAttribute,
                ),
                'Delete',
                [],
                DeleteFilterPreferencesForm::class,
            ),
        ];

        return implode(' ', $actions);
    }
}
