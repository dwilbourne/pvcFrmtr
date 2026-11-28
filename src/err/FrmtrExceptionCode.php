<?php

declare(strict_types=1);

namespace pvc\frmtr\err;

use pvc\err\metadata\ErrorCategory;
use pvc\err\metadata\Packages;
use pvc\err\metadata\RetryPolicy;
use pvc\err\metadata\Severity;
use pvc\interfaces\err\XCodeInterface;

enum FrmtrExceptionCode: string implements XCodeInterface
{
    case InvalidMinMaxFractionalDigitException = 'InvalidMinMaxFractionalDigitException';
    case InvalidRoundingModeException = 'InvalidRoundingModeException';
    case UndefinedMessageException = 'UndefinedMessageException';
    case ArrayFlattenerException = 'ArrayFlattenerException';
    case NoFormatterForValueTypeException = 'NoFormatterForValueTypeException';

    public function code(): string
    {
        return $this->value;
    }

    public function messageTemplate(): string
    {
        return match ($this) {
            self::InvalidMinMaxFractionalDigitException => 'min / max fractional digits must be greater than or equal to zero',
            self::InvalidRoundingModeException => 'rounding mode must be set to one of the number formatter rounding constants e.g. NumberFormatter::ROUND_HALFUP',
            self::UndefinedMessageException => 'Catalog has no message that corresponds to msg id ${msgId}',
            self::ArrayFlattenerException => 'ArrayFrmtrSquareBracket requires that all values in the array are strings.',
            self::NoFormatterForValueTypeException => 'No formatter found for value of type ${type}',
        };
    }

    public function package(): int
    {
        return Packages::PVC_FRMTR->value;
    }

    public function errorCategory(): int
    {
        return match ($this) {
            self::InvalidMinMaxFractionalDigitException => ErrorCategory::DomainLogic->value,
            self::InvalidRoundingModeException => ErrorCategory::DomainLogic->value,
            self::UndefinedMessageException => ErrorCategory::NotFound->value,
            self::ArrayFlattenerException => ErrorCategory::DomainLogic->value,
            self::NoFormatterForValueTypeException => ErrorCategory::NotFound->value,
        };
    }

    /**
     * @return int
     */
    public function severity(): int
    {
        return Severity::ERROR->value;
    }

    public function retryPolicy(): int
    {
        return RetryPolicy::None->value;
    }
}