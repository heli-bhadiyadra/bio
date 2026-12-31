<?php

declare(strict_types=1);

namespace Nitsan\NsGoogleMap\Domain\Repository;

use TYPO3\CMS\Extbase\Persistence\Generic\QueryResult;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;

/***
 *
 * This file is part of the "Google Map" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 *  (c) 2023
 *
 ***/

/**
 * The repository for Addresses
 */
class AddressRepository extends Repository
{
    /**
     * Get records based on sorting order
     *
     * @param array $addressId,
     * @param string|null $sort,
     * @param string|null $sortBy,
     * @param string|null $sortType,
     * @return array|QueryResultInterface
     */
    public function findAddress($addressId, $sort, $sortBy, $sortType)
    {
        $query = $this->createQuery();
        $query->getQuerySettings()->setRespectStoragePage(false);
        $query->matching(
            $query->in('uid', $addressId)
        );
        if ($sort && $sortType == 'ORDER_ASCENDING') {
            $query->setOrderings(
                [
                    $sortBy => QueryInterface::ORDER_ASCENDING,
                ]
            );
        }
        if ($sort && $sortType == 'ORDER_DESCENDING') {
            $query->setOrderings(
                [
                    $sortBy => QueryInterface::ORDER_DESCENDING,
                ]
            );
        }
        $result = $query->execute();
        return $result;
    }

    /**
     * Get all records with sorting
     *
     * @param string|null $sort
     * @param string|null $sortBy
     * @param string|null $sortType
     * @return array|QueryResultInterface
     */
    public function findAllAddresses($sort, $sortBy, $sortType)
    {
        $query = $this->createQuery();
        $query->getQuerySettings()->setRespectStoragePage(false);
        if ($sort && $sortType == 'ORDER_ASCENDING') {
            $query->setOrderings(
                [
                    $sortBy => QueryInterface::ORDER_ASCENDING,
                ]
            );
        }
        if ($sort && $sortType == 'ORDER_DESCENDING') {
            $query->setOrderings(
                [
                    $sortBy => QueryInterface::ORDER_DESCENDING,
                ]
            );
        }

        $result = $query->execute();
        return $result;
    }

    /**
     * Find records based on filteration
     *
     * @param array $filter
     * @return array|QueryResult
     */
    public function findRecord(array $filter): array
    {
        $query = $this->createQuery();

        if (! empty($filter['storage'])) {
            $query->getQuerySettings()->setStoragePageIds($filter['storage']);
        } else {
            $query->getQuerySettings()->setRespectStoragePage(false);
        }

        $constraints = [];

        $fieldMap = [
            'title'       => 'title',
            'more_info'   => 'more_info',
            'infocontent' => 'infocontent',
        ];

        if (! empty($filter['title'])) {
            $searchTerm = '%' . $filter['title'] . '%';

            $fields = ! empty($filter['searchoptions'])
                ? $filter['searchoptions']
                : ['title'];

            $or = [];

            foreach ($fields as $field) {
                if (isset($fieldMap[$field])) {
                    $or[] = $query->like($fieldMap[$field], $searchTerm);
                }
            }

            if (! empty($or)) {
                $constraints[] = $query->logicalOr(...$or);
            }
        }

        if (! empty($filter['address'])) {
            $constraints[] = $query->like('address', '%' . $filter['address'] . '%');
        }

        if (! empty($constraints)) {
            $query->matching($query->logicalAnd(...$constraints));
        }

        return $query->execute()->toArray();
    }
}
