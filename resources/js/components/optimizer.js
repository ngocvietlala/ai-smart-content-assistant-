export default function optimizer(endpoint) {
    return {
        endpoint,
        text: '',
        loading: false,
        error: '',
        result: null,

        async process() {
            if (this.loading || !this.text.trim()) return;

            this.loading = true;
            this.error = '';
            this.result = null;

            try {
                const response = await fetch(this.endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ text: this.text }),
                });

                if (response.status === 429) {
                    this.error = 'Too many requests — please wait a moment and try again.';
                    return;
                }

                const data = await response.json();

                if (!response.ok) {
                    this.error =
                        data.error ||
                        data.errors?.text?.[0] ||
                        'Something went wrong. Please try again.';
                    return;
                }

                this.result = data;
            } catch (e) {
                this.error = 'Network error. Please check your connection and try again.';
            } finally {
                this.loading = false;
            }
        },

        copy(value) {
            if (value) navigator.clipboard?.writeText(value);
        },
    };
}
