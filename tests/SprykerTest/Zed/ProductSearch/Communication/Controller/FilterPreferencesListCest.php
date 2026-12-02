<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductSearch\Communication\Controller;

use Codeception\Example;
use SprykerTest\Zed\ProductSearch\ProductSearchCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group ProductSearch
 * @group Communication
 * @group Controller
 * @group FilterPreferencesListCest
 * Add your own group annotations below this line
 */
class FilterPreferencesListCest
{
    /**
     * @uses \Spryker\Zed\ProductSearch\Communication\Controller\FilterPreferencesController::indexAction()
     *
     * @var string
     */
    protected const URL_FILTER_PREFERENCES_LIST = '/product-search/filter-preferences';

    /**
     * @uses \Spryker\Zed\ProductSearch\Communication\Controller\FilterPreferencesController::tableAction()
     *
     * @var string
     */
    protected const URL_FILTER_PREFERENCES_TABLE = '/product-search/filter-preferences/table';

    /**
     * @var string
     */
    protected const COLUMN_SEARCH_ENABLED_MARKUP = '"searchable": true';

    /**
     * @var string
     */
    protected const DATABASE_COLUMN_CLASS_MARKUP = 'column-spy_';

    /**
     * @var string
     */
    protected const SEARCH_TERM = 'color';

    public function filterPreferencesTableUsesGlobalSearchInsteadOfColumnSearch(ProductSearchCommunicationTester $i): void
    {
        $i->amOnPage(static::URL_FILTER_PREFERENCES_LIST);
        $i->seeResponseCodeIs(200);
        $i->dontSeeInSource(static::COLUMN_SEARCH_ENABLED_MARKUP);
    }

    public function filterPreferencesTableDoesNotExposeDatabaseColumnNames(ProductSearchCommunicationTester $i): void
    {
        $i->amOnPage(static::URL_FILTER_PREFERENCES_LIST);
        $i->seeResponseCodeIs(200);
        $i->dontSeeInSource(static::DATABASE_COLUMN_CLASS_MARKUP);
    }

    public function filterPreferencesTableGlobalSearchIsExecutable(ProductSearchCommunicationTester $i): void
    {
        $i->listDataTable(static::URL_FILTER_PREFERENCES_TABLE, ['search' => ['value' => static::SEARCH_TERM]]);
        $i->seeDataTable();
    }

    /**
     * @example { "column": 0 }
     * @example { "column": 1 }
     * @example { "column": 2 }
     */
    public function filterPreferencesTableSortingIsExecutable(ProductSearchCommunicationTester $i, Example $example): void
    {
        $i->listDataTable(static::URL_FILTER_PREFERENCES_TABLE, ['order' => [['column' => $example['column'], 'dir' => 'desc']]]);
        $i->seeDataTable();
    }
}
