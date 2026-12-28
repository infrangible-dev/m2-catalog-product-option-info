<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionInfo\Block\Product\View\Options\Info;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionInfo\Model\Info;
use Magento\Framework\DataObject;
use Magento\Framework\View\Element\Template;

/**
 * Shows an info box.
 */
abstract class AbstractInfo extends Template
{
    /** @var string[] */
    private const ALLOWED_TAGS = ['a', 'b', 'br', 'em', 'i', 'li', 'ol', 'p', 'span', 'strong', 'u', 'ul'];

    /**
     * @param Template\Context $context
     * @param Variables $variables
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Template\Context $context,
        protected Variables $variables,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the option or the option value with the info box.
     *
     * @return DataObject
     */
    abstract protected function getInfoObject(): DataObject;

    /**
     * Checks if there is something to show.
     *
     * @return bool
     */
    public function hasInfo(): bool
    {
        return $this->hasText() || $this->getImageUrl() !== '';
    }

    /**
     * Checks if there is a headline or a text.
     *
     * @return bool
     */
    public function hasText(): bool
    {
        return $this->getHeadline() !== '' || $this->getDescription() !== '';
    }

    /**
     * Returns the headline.
     *
     * @return string
     */
    public function getHeadline(): string
    {
        return $this->variables->stringValueOrDefault($this->getInfoObject()->getData(Info::FIELD_HEADLINE));
    }

    /**
     * Returns the text.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->variables->stringValueOrDefault($this->getInfoObject()->getData(Info::FIELD_DESCRIPTION));
    }

    /**
     * Returns the address of the image, without characters that end the address in CSS.
     *
     * @return string
     */
    public function getImageUrl(): string
    {
        $image = $this->getInfoObject()->getData(Info::FIELD_IMAGE);
        $image = is_array($image) ? reset($image) : null;
        $url = is_array($image) ? $this->variables->stringValueOrDefault($image['url'] ?? '') : '';

        return strtr(
            $url,
            [' ' => '%20', '"' => '%22', "'" => '%27', '(' => '%28', ')' => '%29', '\\' => '%5C', "\n" => '']
        );
    }

    /**
     * Returns the HTML tags that the headline and the text can contain.
     *
     * @return string[]
     */
    public function getAllowedTags(): array
    {
        return self::ALLOWED_TAGS;
    }
}
