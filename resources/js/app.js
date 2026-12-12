import './bootstrap';
import * as bootstrap from 'bootstrap';
import { createApp } from 'vue';
import AnchorButtonComponent from './components/AnchorButtonComponent.vue';
import InputComponent from './components/InputComponent.vue';
import ButtonComponent from './components/ButtonComponent.vue';
import IconComponent from './components/IconComponent.vue';
import StatusBadgeComponent from './components/StatusBadgeComponent.vue';

const root = document.getElementById('app');

const app = createApp({
    data() {
        return {
            pegawais: JSON.parse(root.dataset.pegawais || '[]'),
            search: '',
            filter: 'Semua',
            page: 1,
            perPage: 10,
            busy: null,
            toasts: [],
            toastSeq: 0,
            confirmState: { title: '', message: '', okText: 'Ya, lanjutkan', variant: 'danger', resolve: null },
            confirmAnswered: false,
            modal: null,
        };
    },
    computed: {
        hadirCount()  { return this.pegawais.filter(p => p.status_kehadiran === 'Hadir').length; },
        pulangCount() { return this.pegawais.filter(p => p.status_kehadiran === 'Pulang').length; },
        absenCount()  { return this.pegawais.filter(p => p.status_kehadiran === 'Absen').length; },
        filtered() {
            const q = this.search.toLowerCase();
            return this.pegawais.filter(p =>
                (this.filter === 'Semua' || p.status_kehadiran === this.filter) &&
                (q === '' || p.nama_pegawai.toLowerCase().includes(q))
            );
        },
        lastPage() { return Math.max(1, Math.ceil(this.filtered.length / this.perPage)); },
        from()     { return this.filtered.length === 0 ? 0 : (this.page - 1) * this.perPage + 1; },
        to()       { return Math.min(this.page * this.perPage, this.filtered.length); },
        pageItems() {
            const start = (this.page - 1) * this.perPage;
            return this.filtered.slice(start, start + this.perPage);
        },
        pageNumbers() {
            const last = this.lastPage, cur = this.page, out = [];
            const show = new Set([1, last, cur - 1, cur, cur + 1]);
            let prev = 0;
            for (let n = 1; n <= last; n++) {
                if (!show.has(n)) continue;
                if (n - prev > 1) out.push({ key: `gap-${n}`, gap: true });
                out.push({ key: `p-${n}`, value: n, gap: false });
                prev = n;
            }
            return out;
        },
    },
    watch: {
        search() { this.page = 1; },
        filter() { this.page = 1; },
        lastPage(n) { if (this.page > n) this.page = n; },
    },
    mounted() {
        JSON.parse(root.dataset.flash || '[]').forEach(f => this.notify(f.message, f.type));

        const el = this.$refs.confirmModal;
        if (el) {
            this.modal = new bootstrap.Modal(el);
            el.addEventListener('hidden.bs.modal', () => {
                if (!this.confirmAnswered && this.confirmState.resolve) this.confirmState.resolve(false);
                this.confirmState.resolve = null;
            });
        }
    },
    methods: {
        formatTime(datetime) {
            if (!datetime) return '-';
            return datetime.substring(11, 16);
        },
        pct(n) {
            return this.pegawais.length === 0 ? 0 : Math.round((n / this.pegawais.length) * 100);
        },
        initials(nama) {
            const kata = nama.trim().split(/\s+/).filter(Boolean);
            if (kata.length === 0) return '?';
            return (kata[0][0] + (kata.length > 1 ? kata[1][0] : '')).toUpperCase();
        },
        avatarClass(nama) {
            let h = 0;
            for (const c of nama) h = (h * 31 + c.charCodeAt(0)) % 6;
            return `avatar-${h}`;
        },
        setFilter(status) {
            this.filter = this.filter === status ? 'Semua' : status;
        },
        resetFilter() {
            this.search = '';
            this.filter = 'Semua';
        },
        goto(n) {
            if (n >= 1 && n <= this.lastPage) this.page = n;
        },
        notify(message, type = 'success') {
            const id = ++this.toastSeq;
            this.toasts.push({ id, message, type });
            setTimeout(() => this.dismiss(id), 5000);
        },
        dismiss(id) {
            this.toasts = this.toasts.filter(t => t.id !== id);
        },
        ask({ title, message, okText = 'Ya, lanjutkan', variant = 'danger' }) {
            return new Promise(resolve => {
                this.confirmAnswered = false;
                this.confirmState = { title, message, okText, variant, resolve };
                this.modal.show();
            });
        },
        confirmOk() {
            this.confirmAnswered = true;
            const resolve = this.confirmState.resolve;
            this.modal.hide();
            if (resolve) resolve(true);
        },
        async askDelete(event, nama) {
            event.preventDefault();
            const form = event.currentTarget.closest('form');
            const ok = await this.ask({
                title: 'Hapus data pegawai?',
                message: `Data ${nama} beserta seluruh riwayat kehadirannya akan dihapus permanen.`,
                okText: 'Ya, hapus',
                variant: 'danger',
            });
            if (ok) form.submit();
        },
        async setStatus(pegawai, status) {
            if (this.busy !== null || pegawai.status_kehadiran === status) return;

            if (status === 'Absen') {
                const ok = await this.ask({
                    title: 'Ubah status ke Absen?',
                    message: `Jam hadir dan jam pulang ${pegawai.nama_pegawai} akan dihapus.`,
                    okText: 'Ya, ubah ke Absen',
                    variant: 'danger',
                });
                if (!ok) return;
            }

            this.busy = pegawai.id;
            try {
                const { data } = await axios.patch(`/pegawai/${pegawai.id}/kehadiran`, { status_kehadiran: status });
                Object.assign(pegawai, data);
                const jam = status === 'Hadir' ? this.formatTime(data.waktu_hadir) : this.formatTime(data.waktu_pulang);
                const pesan = status === 'Absen'
                    ? 'status diubah ke Absen.'
                    : `${status === 'Hadir' ? 'hadir' : 'pulang'} pukul ${jam}.`;
                this.notify(`${pegawai.nama_pegawai}: ${pesan}`, 'success');
            } catch (error) {
                this.notify(error.response?.data?.message || 'Gagal memperbarui data kehadiran.', 'danger');
            } finally {
                this.busy = null;
            }
        },
    }
});

app.component('a-btn-component', AnchorButtonComponent);
app.component('btn-component', ButtonComponent);
app.component('input-component', InputComponent);
app.component('icon-component', IconComponent);
app.component('status-badge-component', StatusBadgeComponent);

app.mount('#app');