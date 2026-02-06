<template>
    <div class="card">
        <div class="badge">
            <span>🐥 FB Ads Tool nhỏ</span>
            <span class="badge-env" v-if="isDev">DEV</span>
        </div>

        <div class="title">Login Facebook &amp; lấy danh sách tài khoản quảng cáo</div>
        <div class="subtitle">
            Bấm nút bên dưới để login bằng Facebook. Sau khi login thành công, hệ thống sẽ gọi Graph API
            và hiển thị toàn bộ tài khoản quảng cáo mà tài khoản đó có quyền truy cập.
        </div>

        <div v-if="error" class="error">
            {{ error }}
        </div>

        <button
            class="btn-facebook"
            type="button"
            @click="onLogin"
        >
            <span v-if="loadingLogin">⏳ Đang chuyển tới Facebook...</span>
            <span v-else>🔑 Login với Facebook</span>
        </button>

        <div v-if="adAccounts && adAccounts.length" class="section">
            <div class="section-header">
                <div>
                    <div class="section-title">Tài khoản quảng cáo</div>
                    <div class="section-subtitle">
                        Tìm thấy {{ adAccounts.length }} tài khoản từ Facebook Graph API.
                    </div>
                </div>
                <button class="btn-refresh" type="button" @click="refresh">
                    🔄 Refresh
                </button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tên</th>
                        <th>Account ID</th>
                        <th>ID</th>
                        <th>Trạng thái</th>
                        <th>Tiền tệ</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(account, index) in adAccounts" :key="account.id || index">
                        <td>{{ index + 1 }}</td>
                        <td>{{ account.name ?? '-' }}</td>
                        <td>{{ account.account_id ?? '-' }}</td>
                        <td>{{ account.id ?? '-' }}</td>
                        <td>
                            <span
                                v-if="account.account_status === 1"
                                class="tag tag-active"
                            >
                                Active
                            </span>
                            <span
                                v-else
                                class="tag tag-disabled"
                            >
                                {{ account.account_status ?? 'Unknown' }}
                            </span>
                        </td>
                        <td>{{ account.currency ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-else-if="adAccounts && !adAccounts.length" class="empty">
            Tài khoản Facebook này hiện chưa có tài khoản quảng cáo nào (hoặc chưa được cấp quyền).
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    adAccounts: {
        type: Array,
        default: () => null,
    },
    error: {
        type: String,
        default: null,
    },
    routes: {
        type: Object,
        default: () => ({}),
    },
});

const loadingLogin = ref(false);

const isDev = computed(() => import.meta.env.DEV);

const onLogin = () => {
    if (!props.routes.facebookRedirect) {
        // fallback: reload trang để server render error nếu thiếu route
        window.location.reload();
        return;
    }

    loadingLogin.value = true;
    window.location.href = props.routes.facebookRedirect;
};

const refresh = () => {
    // đơn giản: reload lại trang để gọi lại callback (hoặc sau này có thể làm API riêng)
    window.location.reload();
};
</script>

<style scoped>
.card {
    background: #ffffff;
    border-radius: 16px;
    padding: 24px 28px;
    box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
    max-width: 720px;
    width: 100%;
}
.title {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 4px;
}
.subtitle {
    font-size: 14px;
    color: #6b7280;
    margin-bottom: 20px;
}
.btn-facebook {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #1877f2;
    color: #ffffff;
    padding: 10px 18px;
    border-radius: 999px;
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
    border: none;
    cursor: pointer;
    box-shadow: 0 8px 16px rgba(24, 119, 242, 0.35);
}
.btn-facebook:hover {
    background: #1459b3;
}
.badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #eff6ff;
    color: #1d4ed8;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 500;
    margin-bottom: 16px;
}
.badge-env {
    background: #dcfce7;
    color: #16a34a;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 10px;
}
.error {
    background: #fef2f2;
    color: #b91c1c;
    border-radius: 12px;
    padding: 10px 12px;
    font-size: 13px;
    margin-bottom: 16px;
    border: 1px solid #fecaca;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 16px;
    font-size: 13px;
}
th,
td {
    padding: 8px 10px;
    text-align: left;
    border-bottom: 1px solid #e5e7eb;
}
th {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #6b7280;
    background: #f9fafb;
}
tr:hover td {
    background: #f9fafb;
}
.tag {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 11px;
}
.tag-active {
    background: #ecfdf5;
    color: #047857;
}
.tag-disabled {
    background: #fef2f2;
    color: #b91c1c;
}
.empty {
    font-size: 13px;
    color: #6b7280;
    margin-top: 8px;
}
.section {
    margin-top: 20px;
}
.section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 4px;
}
.section-title {
    font-size: 15px;
    font-weight: 600;
}
.section-subtitle {
    font-size: 12px;
    color: #9ca3af;
}
.btn-refresh {
    border-radius: 999px;
    border: 1px solid #e5e7eb;
    background: #f9fafb;
    font-size: 12px;
    padding: 4px 10px;
    cursor: pointer;
}
.btn-refresh:hover {
    background: #e5e7eb;
}
</style>


