/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'jquery',
    'jquery-ui-modules/widget'
], function ($) {
    'use strict';

    // $.widget() returns the constructor, which is $.infrangible.productOptionsInfo
    return $.widget('infrangible.productOptionsInfo', {
        options: {
            labelSelector: '.field:not(.choice) > label > span, .field > fieldset > legend > span',
            triggerClass: 'product-option-info-trigger',
            dialogClass: 'product-option-info-dialog'
        },

        /**
         * Moves the info boxes to their options, and opens them with the mouse, the keyboard or a touch.
         */
        _create: function () {
            const self = this;

            this.openInfo = null;
            this.openSource = null;

            this.element.find('[data-option-id]').each(function () {
                self._prepareOption($(this), $(this).data('option-id'));
            });

            this._on(this.document, {
                pointerdown: '_onPointerDown',
                keydown: '_onKeyDown'
            });
        },

        /**
         * Connects the label and the values of an option with their info boxes.
         *
         * @param {jQuery} option
         * @param {Number} optionId
         */
        _prepareOption: function (option, optionId) {
            const self = this,
                info = $('#option-info-' + optionId),
                label = option.find(this.options.labelSelector).first();

            if (info.length && label.length) {
                this._moveInfo(option, info);
                label.attr('tabindex', 0);
                this._addTrigger(label, label, info);
            }

            option.find('.field.choice').each(function () {
                const choice = $(this),
                    input = choice.find('input[type="radio"], input[type="checkbox"]').first(),
                    valueInfo = self._getValueInfo(optionId, input.val());

                if (valueInfo.length) {
                    self._moveInfo(option, valueInfo);
                    self._addTrigger(choice, input, valueInfo);
                }
            });

            this._prepareSelect2(option, optionId);
        },

        /**
         * Opens the info boxes of the values in a list with Select2, which creates its entries each time it is opened.
         *
         * @param {jQuery} option
         * @param {Number} optionId
         */
        _prepareSelect2: function (option, optionId) {
            const self = this,
                prefix = 'select2-select_' + optionId + '-result-';

            option.on('mouseenter', '.select2-results__option', function () {
                const entryId = this.id || '',
                    info = self._getValueInfo(optionId, entryId.substring(entryId.lastIndexOf('-') + 1));

                if (entryId.indexOf(prefix) === 0 && info.length) {
                    self._moveInfo(option, info);
                    $(this).addClass(self.options.triggerClass);
                    self._open(info, 'pointer');
                }
            });

            option.on('mouseleave', '.select2-results__option', function () {
                self._close('pointer');
            });

            option.on('select2:close', function () {
                self._close();
            });
        },

        /**
         * Returns the info box of a value.
         *
         * @param {Number} optionId
         * @param {String} valueId
         * @returns {jQuery}
         */
        _getValueInfo: function (optionId, valueId) {
            return /^\d+$/.test(valueId) ? $('#option-value-info-' + optionId + '-' + valueId) : $();
        },

        /**
         * Moves an info box to its option, where it is positioned.
         *
         * @param {jQuery} option
         * @param {jQuery} info
         */
        _moveInfo: function (option, info) {
            if (!info.parent().hasClass(this.options.dialogClass)) {
                $('<div>').addClass(this.options.dialogClass).append(info).appendTo(option);
            }
        },

        /**
         * Opens an info box with an element.
         *
         * @param {jQuery} trigger
         * @param {jQuery} focusElement the element for the keyboard
         * @param {jQuery} info
         */
        _addTrigger: function (trigger, focusElement, info) {
            const self = this,
                describedBy = focusElement.attr('aria-describedby');

            trigger.addClass(this.options.triggerClass).data('option-info', info);
            focusElement.attr('aria-describedby', (describedBy ? describedBy + ' ' : '') + info.attr('id'));

            trigger.on('pointerenter', function (event) {
                if (event.originalEvent.pointerType !== 'touch') {
                    self._open(info, 'pointer');
                }
            });

            trigger.on('pointerleave', function (event) {
                if (event.originalEvent.pointerType !== 'touch') {
                    self._close('pointer');
                }
            });

            trigger.on('pointerup', function (event) {
                if (event.originalEvent.pointerType === 'touch') {
                    self._open(info, 'touch');
                }
            });

            focusElement.on('focus', function () {
                if (this.matches(':focus-visible')) {
                    self._open(info, 'focus');
                }
            });

            focusElement.on('blur', function () {
                self._close('focus');
            });
        },

        /**
         * Opens an info box, and closes the one that was open before.
         *
         * @param {jQuery} info
         * @param {String} source
         */
        _open: function (info, source) {
            this._close();
            this.openInfo = info.show();
            this.openSource = source;
        },

        /**
         * Closes the open info box.
         *
         * @param {String} [source] only closes an info box that was opened with this source
         */
        _close: function (source) {
            if (this.openInfo && (!source || source === this.openSource)) {
                this.openInfo.hide();
                this.openInfo = null;
                this.openSource = null;
            }
        },

        /**
         * Closes the info box with the next touch, except for one of its links.
         *
         * @param {jQuery.Event} event
         */
        _onPointerDown: function (event) {
            if (this.openSource === 'touch' && !$(event.target).closest('a', this.openInfo[0]).length) {
                this._close();
            }
        },

        /**
         * Closes the info box with the escape key.
         *
         * @param {jQuery.Event} event
         */
        _onKeyDown: function (event) {
            if (event.key === 'Escape') {
                this._close();
            }
        }
    });
});
