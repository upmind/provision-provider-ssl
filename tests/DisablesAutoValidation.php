<?php

declare(strict_types=1);

namespace Upmind\ProvisionProviders\SslCertificates\Tests;

use Upmind\ProvisionBase\Provider\DataSet\DataSet;

trait DisablesAutoValidation
{
    /**
     * Disable auto-validation on a data set, for tests that pass partial values.
     *
     * @template T of DataSet
     *
     * @param T $dataSet
     *
     * @return T
     */
    private function unvalidated(DataSet $dataSet): DataSet
    {
        $dataSet->autoValidation(false);

        return $dataSet;
    }
}
