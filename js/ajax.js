// AJAX Wrapper

const Ajax = {
    baseURL: 'api/',

    // AJAX base request helper
    async request(endpoint, options = {}, event = null) {
        if (event) event.preventDefault();

        try {
            const opts = {
                cache: 'no-store',
                credentials: 'same-origin',
                ...options
            };
            
            const response = await fetch(this.baseURL + endpoint, opts);
            
            if (!response.ok) throw new Error(`Request failed with status: ${response.status}`);
            
            const contentType = response.headers.get("content-type");
            return contentType?.includes("application/json") 
                ? await response.json() 
                : await response.text();
            
        } catch (error) {
            console.error('Ajax Error:', error);
            return { success: false, error: error.message || "Network error" };
        }
    },

    // AJAX GET request
    async get(endpoint, params = {}, event = null) {
        const query = new URLSearchParams(params).toString();
        const url = query ? `${endpoint}?${query}` : endpoint;
        return this.request(url, { method: 'GET' }, event);
    },

    // AJAX POST request
    async post(endpoint, data = {}, event = null) {
        const options = { method: 'POST' };

        if (data instanceof FormData) {
            options.body = data;
        } else {
            options.headers = { 'Content-Type': 'application/json' };
            options.body = JSON.stringify(data);
        }

        return this.request(endpoint, options, event);
    },

    // submit form via AJAX
    async submitForm(event, endpoint) {
        if (event) event.preventDefault();
        const formData = new FormData(event.target);
        return this.post(endpoint, formData);
    }
};
