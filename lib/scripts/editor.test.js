/**
 * Tests for dw_editor list indentation via keydown and beforeinput
 *
 * Run with:
 *
 * node lib/scripts/editor.test.js
 */

'use strict';

const assert = require('assert');
const fs = require('fs');
const path = require('path');
const vm = require('vm');

function createTextarea(value, start, end = start, readOnly = false) {
    return {
        id: 'wiki__text',
        value,
        selectionStart: start,
        selectionEnd: end,
        scrollTop: 0,
        scrollHeight: 0,
        readOnly,
        focused: false,
        focus() {
            this.focused = true;
        },
        setSelectionRange(newStart, newEnd) {
            this.selectionStart = newStart;
            this.selectionEnd = newEnd;
        },
    };
}

function createJQueryStub(textarea) {
    const handlers = {};

    const $editor = textarea ? {
        length: 1,
        0: textarea,
        attr(name) {
            if (name === 'readOnly') {
                return textarea.readOnly ? 'readonly' : undefined;
            }
            return undefined;
        },
        keydown(fn) {
            handlers.keydown = handlers.keydown || [];
            handlers.keydown.push(fn);
            return this;
        },
        on(eventName, fn) {
            handlers[eventName] = handlers[eventName] || [];
            handlers[eventName].push(fn);
            return this;
        },
    } : {
        length: 0,
    };

    function jQuery(selector) {
        if (typeof selector === 'function') {
            return;
        }
        if (selector === '#wiki__text') {
            return $editor;
        }
        return { length: 0 };
    }

    jQuery.inArray = (value, arr) => arr.indexOf(value);

    return { jQuery, handlers };
}

function loadEditor(textarea) {
    const { jQuery, handlers } = createJQueryStub(textarea);
    const context = {
        jQuery,
        is_opera: false,
        console,
    };
    vm.createContext(context);

    const textselectionSrc = fs.readFileSync(path.join(__dirname, 'textselection.js'), 'utf8');
    const editorSrc = fs.readFileSync(path.join(__dirname, 'editor.js'), 'utf8');
    vm.runInContext(textselectionSrc, context, { filename: 'textselection.js' });
    vm.runInContext(editorSrc, context, { filename: 'editor.js' });

    return { dw_editor: context.dw_editor, handlers };
}

function createKeydownEvent(keyCode) {
    const event = {
        keyCode,
        ctrlKey: false,
        defaultPrevented: false,
        preventDefault() {
            this.defaultPrevented = true;
        },
    };
    return event;
}

function createBeforeInputEvent(props, wrapAsJQuery = true) {
    const originalEvent = {
        cancelable: true,
        isComposing: false,
        inputType: 'insertText',
        data: ' ',
        defaultPrevented: false,
        preventDefault() {
            this.defaultPrevented = true;
        },
        ...props,
    };

    if (!wrapAsJQuery) {
        return originalEvent;
    }

    let prevented = false;
    return {
        originalEvent,
        // jQuery.Event does not copy InputEvent.inputType/isComposing and uses .data for handler data
        data: undefined,
        preventDefault() {
            prevented = true;
            originalEvent.preventDefault();
        },
        isDefaultPrevented() {
            return prevented;
        },
    };
}

function simulateNativeInsertion(textarea, text) {
    textarea.value =
        textarea.value.slice(0, textarea.selectionStart) +
        text +
        textarea.value.slice(textarea.selectionEnd);
    const nextPos = textarea.selectionStart + text.length;
    textarea.selectionStart = nextPos;
    textarea.selectionEnd = nextPos;
}

function runTests() {
    // 1. init registers both keydown and beforeinput on a writable textarea
    {
        const textarea = createTextarea('  * ', 4);
        const { dw_editor, handlers } = loadEditor(textarea);
        dw_editor.init();

        assert.strictEqual((handlers.keydown || []).length, 1);
        assert.strictEqual(handlers.keydown[0], dw_editor.keyHandler);
        assert.strictEqual((handlers.beforeinput || []).length, 1);
        assert.strictEqual(handlers.beforeinput[0], dw_editor.beforeInputHandler);
    }

    // 2. init does not register input handlers on a readOnly textarea
    {
        const textarea = createTextarea('  * ', 4, 4, true);
        const { dw_editor, handlers } = loadEditor(textarea);
        dw_editor.init();

        assert.strictEqual((handlers.keydown || []).length, 0);
        assert.strictEqual((handlers.beforeinput || []).length, 0);
    }

    // 3. Android spacebar (keydown 229 + cancelable beforeinput) on first line, followed by typing x
    {
        const textarea = createTextarea('  * ', 4);
        const { dw_editor } = loadEditor(textarea);

        const keydown = createKeydownEvent(229);
        const keyResult = dw_editor.keyHandler.call(textarea, keydown);
        assert.strictEqual(keyResult, undefined);
        assert.strictEqual(keydown.defaultPrevented, false);

        const beforeInput = createBeforeInputEvent({
            cancelable: true,
            isComposing: false,
            inputType: 'insertText',
            data: ' ',
        });
        dw_editor.beforeInputHandler.call(textarea, beforeInput);
        assert.strictEqual(beforeInput.isDefaultPrevented(), true);
        assert.strictEqual(beforeInput.originalEvent.defaultPrevented, true);
        assert.strictEqual(textarea.value, '    * ');
        assert.strictEqual(textarea.selectionStart, 6);
        assert.strictEqual(textarea.selectionEnd, 6);

        const xInput = createBeforeInputEvent({
            cancelable: true,
            isComposing: false,
            inputType: 'insertText',
            data: 'x',
        });
        dw_editor.beforeInputHandler.call(textarea, xInput);
        assert.strictEqual(xInput.isDefaultPrevented(), false);
        simulateNativeInsertion(textarea, 'x');
        assert.strictEqual(textarea.value, '    * x');
        assert.strictEqual(textarea.selectionStart, 7);
    }

    // 4. Later line with hyphen and suffix text preserves suffix and adjacent lines
    {
        const textarea = createTextarea('First line\n  - trailing text\nThird line', 15);
        const { dw_editor } = loadEditor(textarea);

        const beforeInput = createBeforeInputEvent({
            cancelable: true,
            isComposing: false,
            inputType: 'insertText',
            data: ' ',
        });
        dw_editor.beforeInputHandler.call(textarea, beforeInput);
        assert.strictEqual(beforeInput.isDefaultPrevented(), true);
        assert.strictEqual(textarea.value, 'First line\n    - trailing text\nThird line');
        assert.strictEqual(textarea.selectionStart, 17);
        assert.strictEqual(textarea.selectionEnd, 17);
    }

    // 5. Native (non-jQuery-wrapped) beforeinput event works as well
    {
        const textarea = createTextarea('  - ', 4);
        const { dw_editor } = loadEditor(textarea);

        const beforeInput = createBeforeInputEvent({
            cancelable: true,
            isComposing: false,
            inputType: 'insertText',
            data: ' ',
        }, false);
        dw_editor.beforeInputHandler.call(textarea, beforeInput);
        assert.strictEqual(beforeInput.defaultPrevented, true);
        assert.strictEqual(textarea.value, '    - ');
        assert.strictEqual(textarea.selectionStart, 6);
        assert.strictEqual(textarea.selectionEnd, 6);
    }

    // 6. Desktop Space (keydown 32) indents once and suppresses beforeinput
    {
        const textarea = createTextarea('  * ', 4);
        const { dw_editor } = loadEditor(textarea);

        const keydown = createKeydownEvent(32);
        const result = dw_editor.keyHandler.call(textarea, keydown);
        assert.strictEqual(result, false);
        assert.strictEqual(keydown.defaultPrevented, true);
        assert.strictEqual(textarea.value, '    * ');
        assert.strictEqual(textarea.selectionStart, 6);
        assert.strictEqual(textarea.selectionEnd, 6);
    }

    // 7. Ordinary spaces do not indent and do not cancel native insertion
    {
        const cases = [
            ['plain text', 10],
            [' * ', 3],
            ['  *', 3],
            ['  * item', 8],
            ['  *  ', 5],
        ];
        for (const [text, pos] of cases) {
            const textarea = createTextarea(text, pos);
            const { dw_editor } = loadEditor(textarea);

            const beforeInput = createBeforeInputEvent({
                cancelable: true,
                isComposing: false,
                inputType: 'insertText',
                data: ' ',
            });
            dw_editor.beforeInputHandler.call(textarea, beforeInput);
            assert.strictEqual(beforeInput.isDefaultPrevented(), false, `should not prevent for "${text}"`);
            assert.strictEqual(textarea.value, text, `should not mutate "${text}"`);

            const keydown = createKeydownEvent(32);
            const keyResult = dw_editor.keyHandler.call(textarea, keydown);
            assert.strictEqual(keyResult, undefined);
            assert.strictEqual(keydown.defaultPrevented, false);
            assert.strictEqual(textarea.value, text);
        }
    }

    // 8. Typing Space over a non-collapsed selection retains native replacement
    {
        const textarea = createTextarea('  * selected', 4, 12);
        const { dw_editor } = loadEditor(textarea);

        const beforeInput = createBeforeInputEvent({
            cancelable: true,
            isComposing: false,
            inputType: 'insertText',
            data: ' ',
        });
        dw_editor.beforeInputHandler.call(textarea, beforeInput);
        assert.strictEqual(beforeInput.isDefaultPrevented(), false);
        assert.strictEqual(textarea.value, '  * selected');
        simulateNativeInsertion(textarea, ' ');
        assert.strictEqual(textarea.value, '  *  ');
    }

    // 9. Ignored beforeinput variants: non-cancelable, composing, paste, non-single-ASCII-space, already prevented
    {
        const ignoredEvents = [
            { name: 'non-cancelable', props: { cancelable: false, isComposing: false, inputType: 'insertText', data: ' ' } },
            { name: 'composing', props: { cancelable: true, isComposing: true, inputType: 'insertText', data: ' ' } },
            { name: 'paste', props: { cancelable: true, isComposing: false, inputType: 'insertFromPaste', data: ' ' } },
            { name: 'two spaces', props: { cancelable: true, isComposing: false, inputType: 'insertText', data: '  ' } },
            { name: 'nbsp', props: { cancelable: true, isComposing: false, inputType: 'insertText', data: '\u00A0' } },
            { name: 'empty data', props: { cancelable: true, isComposing: false, inputType: 'insertText', data: '' } },
            { name: 'null data', props: { cancelable: true, isComposing: false, inputType: 'insertText', data: null } },
            { name: 'already prevented', props: { cancelable: true, isComposing: false, inputType: 'insertText', data: ' ', defaultPrevented: true } },
        ];

        for (const { name, props } of ignoredEvents) {
            const textarea = createTextarea('  * ', 4);
            const { dw_editor } = loadEditor(textarea);

            const beforeInput = createBeforeInputEvent(props);
            dw_editor.beforeInputHandler.call(textarea, beforeInput);
            assert.strictEqual(textarea.value, '  * ', `should ignore ${name}`);
            assert.strictEqual(textarea.selectionStart, 4, `should not move caret on ${name}`);
            assert.strictEqual(beforeInput.isDefaultPrevented(), false, `should not preventDefault on ${name}`);
        }
    }

    // 10. Existing Backspace unindent behavior in keyHandler still works
    {
        const textarea = createTextarea('    * ', 6);
        const { dw_editor } = loadEditor(textarea);

        const keydown = createKeydownEvent(8);
        const result = dw_editor.keyHandler.call(textarea, keydown);
        assert.strictEqual(result, false);
        assert.strictEqual(keydown.defaultPrevented, true);
        assert.strictEqual(textarea.value, '  * ');
        assert.strictEqual(textarea.selectionStart, 4);
    }

    console.log('All editor tests passed');
}

runTests();
