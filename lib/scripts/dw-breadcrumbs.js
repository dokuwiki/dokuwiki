/* global DOKU_BASE */

/**
 * The trace of the recently visited pages
 *
 * The element stores the trace in the localStorage of the browser.
 */
class DwBreadcrumbs extends HTMLElement {

    /** @var {string} storageKey The localStorage key of the trace */
    storageKey = 'dw-breadcrumbs:' + DOKU_BASE;
    /** @var {string} user The current user, empty for an anonymous visitor */
    user = '';
    /** @var {{id: string, title: string, url: string}[]} pages The pages of the trace, oldest visit first */
    pages = [];

    /**
     * Record the visit of the current page and show the trace
     *
     * The element stays empty when the browser blocks the access to localStorage.
     */
    connectedCallback() {
        this.user = this.getAttribute('user') || '';

        try {
            this.pages = this.parseTrace(localStorage.getItem(this.storageKey));
            this.updateTrace();
            localStorage.setItem(this.storageKey, JSON.stringify({user: this.user, pages: this.pages}));
        } catch (e) {
            return;
        }

        this.render();
    }

    /**
     * Get the pages of a stored trace
     *
     * The result is empty when the stored value is not a trace or when another user stored the trace. Every
     * user gets the trace that an anonymous visitor stored.
     *
     * @param {string|null} stored The JSON from the storage
     * @returns {{id: string, title: string, url: string}[]} The pages, oldest visit first
     */
    parseTrace(stored) {
        let trace;
        try {
            trace = JSON.parse(stored);
        } catch (e) {
            return [];
        }

        if (!trace || !Array.isArray(trace.pages)) return [];
        if (trace.user && trace.user !== this.user) return [];
        return trace.pages;
    }

    /**
     * Move the current page to the end of the trace and cut the trace to the maximum length
     */
    updateTrace() {
        const id = this.getAttribute('page-id');
        if (id !== null) {
            this.pages = this.pages.filter(page => page.id !== id);
            this.pages.push({
                id: id,
                title: this.getAttribute('page-title'),
                url: this.getAttribute('page-url')
            });
        }

        const max = parseInt(this.getAttribute('max'), 10) || 0;
        this.pages = this.pages.slice(Math.max(this.pages.length - max, 0));
    }

    /**
     * Show the label and a list with a link for each page
     *
     * The last page gets the class of the current page.
     */
    render() {
        const label = document.createElement('span');
        label.className = 'bchead';
        label.textContent = this.getAttribute('label');

        const list = document.createElement('ul');
        this.pages.forEach((page, index) => {
            const link = document.createElement('a');
            link.href = page.url;
            link.className = 'breadcrumbs';
            link.title = page.id;
            link.textContent = page.title;

            const text = document.createElement('bdi');
            text.append(link);

            const entry = document.createElement('li');
            if (index === this.pages.length - 1) entry.className = 'curid';
            entry.append(text);
            list.append(entry);
        });

        this.replaceChildren(label, list);
    }
}

customElements.define('dw-breadcrumbs', DwBreadcrumbs);
