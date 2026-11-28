<?php

namespace pvc\frmtr;

use pvc\interfaces\frmtr\msg\FrmtrMsgInterface;
use pvc\interfaces\intl\LocaleInterface;
use pvc\interfaces\msg\DomainCatalogInterface;
use pvc\interfaces\msg\MsgInterface;
use pvc\msg\DomainCatalog;
use pvc\msg\DomainCatalogFileLoaderPhp;

/**
 * @template DataType
 * @extends FrmtrAbstract<DataType>
 */
abstract class FrmtrMsgBased extends FrmtrAbstract
{
    protected string $messagesDir = __DIR__.DIRECTORY_SEPARATOR.'messages';
    protected string $msgDomain = 'formatter';
    protected string $msgId;

    /**
     * @var array<mixed>
     */
    protected array $parameters = [];
    protected DomainCatalogInterface $frmtrDomainCatalog;

    public function __construct(
        protected MsgInterface $msg,
        protected FrmtrMsgInterface $frmtrMsg,
        ?LocaleInterface $locale = null
    ) {
        $loader = new DomainCatalogFileLoaderPhp();
        $loader->setDomainCatalogDirectory($this->messagesDir);
        $this->frmtrDomainCatalog = new DomainCatalog($loader);
        parent::__construct($locale);
    }

    /**
     * @function setFormat
     *
     * @param  non-empty-string  $format
     * there is no error checking the format (msgId) at this point.  When it comes time to output the message, the
     * message library will throw an exception if the msgId cannot be found in the messages store.
     *
     * See the messages directory for the current set of options but 'yes_no' and 'true_false' are valid
     */
    public function setFormat(string $format): void
    {
        $this->msgId = $format;
    }

    /**
     * setParameters
     *
     * @param  array<mixed>  $parameters
     *
     * @return void
     */
    public function setParameters(array $parameters): void
    {
        $this->parameters = $parameters;
    }

    /**
     * format
     *
     * @param  DataType  $value
     *
     * @return string
     */
    protected function formatValue($value): string
    {
        $this->msg->setContent(
            $this->msgDomain,
            $this->msgId,
            $this->parameters
        );
        return $this->frmtrMsg->format($this->msg);
    }
}