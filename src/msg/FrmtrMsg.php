<?php

/**
 * @author: Doug Wilbourne (dougwilbourne@gmail.com)
 */

declare(strict_types=1);

namespace pvc\frmtr\msg;

use MessageFormatter;
use pvc\frmtr\err\FrmtrException;
use pvc\frmtr\err\FrmtrExceptionCode;
use pvc\frmtr\err\NonExistentMessageException;
use pvc\frmtr\FrmtrAbstract;
use pvc\interfaces\frmtr\msg\FrmtrMsgInterface;
use pvc\interfaces\intl\LocaleInterface;
use pvc\interfaces\msg\DomainCatalogInterface;
use pvc\interfaces\msg\MsgInterface;

/**
 * Class MsgFrmtr
 *
 * @extends FrmtrAbstract<MsgInterface>
 */
class FrmtrMsg extends FrmtrAbstract implements FrmtrMsgInterface
{
    public function __construct(
        protected DomainCatalogInterface $domainCatalog,
        ?LocaleInterface $locale = null,
    ) {
        parent::__construct($locale);
    }

    /**
     * format
     *
     * @param MsgInterface $value
     * @return string
     * @throws NonExistentMessageException
     */
    public function format($value): string
    {
        /**
         * Calling the load method will only load a new message set if the messages have not already been loaded. The
         * load method also throws an error if it was unable to load the catalog for the requested domain and locale,
         * so we know that the domain and the locale of the msg match the domain and locale of the catalog
         */
        $this->domainCatalog->load($value->getDomain(), (string)$this->locale);

        $msgId = $value->getMsgId();
        if (!$pattern = $this->domainCatalog->getMessage($msgId)) {
            throw new FrmtrException(
                FrmtrExceptionCode::UndefinedMessageException,
                ['msgId' => $msgId]
            );
        }
        $frmtr = MessageFormatter::create((string)$this->locale, $pattern);

        /**
         * if MessageFormatter fails for some reason, return an empty string
         */
        return $frmtr ? ($frmtr->format($value->getParameters()) ?: '') : '';
    }
}
