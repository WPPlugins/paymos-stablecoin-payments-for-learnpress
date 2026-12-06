<?php

declare(strict_types=1);

namespace PaymosLearnPressVendor\Paymos;

use PaymosLearnPressVendor\Paymos\Http\CurlTransport;
use PaymosLearnPressVendor\Paymos\Http\RetryPolicy;
use PaymosLearnPressVendor\Paymos\Http\RetryingTransport;
use PaymosLearnPressVendor\Paymos\Http\TransportInterface;
use PaymosLearnPressVendor\Paymos\Resources\Balances;
use PaymosLearnPressVendor\Paymos\Resources\Invoices;
use PaymosLearnPressVendor\Paymos\Resources\PaymentChannelDeposits;
use PaymosLearnPressVendor\Paymos\Resources\PaymentChannels;
use PaymosLearnPressVendor\Paymos\Resources\Refunds;
use PaymosLearnPressVendor\Paymos\Resources\System;
use PaymosLearnPressVendor\Paymos\Resources\Withdrawals;

final class Client
{
    /** @var ClientConfig */
    private $config;

    /** @var TransportInterface */
    private $transport;

    /** @var callable */
    private $clock;

    public function __construct(ClientConfig $config, ?TransportInterface $transport = null, ?callable $clock = null)
    {
        $this->config = $config;
        $this->transport = $transport ?: new RetryingTransport(new CurlTransport(), RetryPolicy::default());
        $this->clock = $clock ?: static function () {
            return time();
        };
    }

    public function invoices()
    {
        return new Invoices($this->config, $this->transport, $this->clock);
    }

    public function withdrawals()
    {
        return new Withdrawals($this->config, $this->transport, $this->clock);
    }

    public function refunds(): Refunds
    {
        return new Refunds($this->config, $this->transport, $this->clock);
    }

    public function paymentChannels()
    {
        return new PaymentChannels($this->config, $this->transport, $this->clock);
    }

    /** The confirmed-deposit FEED — one page per call, no iterator; see PaymentChannelDeposits. */
    public function paymentChannelDeposits()
    {
        return new PaymentChannelDeposits($this->config, $this->transport, $this->clock);
    }

    public function balances()
    {
        return new Balances($this->config, $this->transport, $this->clock);
    }

    public function system()
    {
        return new System($this->config, $this->transport, $this->clock);
    }
}
