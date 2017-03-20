<?php namespace App\Services\ElasticSearch;
use App\Models\CatalogCategoryEntity;


/**
 * Class AutocompleteService
 *
 * @package App\Services
 */
class AutocompleteService {
    // List of URL paths to category
    public static $categoryWhitelist = [
        'latest-products.html',
        'jewelry.html',
        'watches.html',
        'brands.html',
    ];

    /**
     * Get all category IDs that need to be white-listed for Elasticsearch
     *
     * This is used to ensure we do not serve up old, unused, or out-of-season categories for autocomplete results (like
     * a Christmas Special category during the middle of July)
     *
     * @return array Indexed array of category IDs
     */
    function getCategoryWhitelist(){
        $categoryIds = [];
        foreach (self::$categoryWhitelist as $categoryPath){
            $category = CatalogCategoryEntity::getByUrlPath($categoryPath);
            if($category){
                $childIds = $category->getChildCategoryIds();
                $categoryIds = array_merge($categoryIds, $childIds);
                $categoryIds[] = $category->getKey();
            }
        }

        return $categoryIds;
    }
}
