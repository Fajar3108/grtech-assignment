<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";
import { ref, onMounted } from "vue";
import { message } from "ant-design-vue";

const quotes = ref([]);
const loading = ref(false);

const fetchQuotes = async () => {
  loading.value = true;

  try {
    const res = await fetch("/api/daily-quotes/fetch", {
      headers: {
        SECRET_TOKEN: "very-secret-token",
      },
    });

    if (!res.ok) {
        const resError = await res.json();
        throw new Error(resError.message || 'Failed to fetch daily quotes');
    };

    quotes.value = await res.json();
  } catch (err) {
    message.error(err);
    console.log(err);
  }

  loading.value = false;
};

onMounted(() => {
  fetchQuotes();
});

const columns = [
  { title: "Author", dataIndex: "a", key: "a" },
  { title: "Quote", dataIndex: "q", key: "q" },
];
</script>

<template>
  <Head title="Daily Quotes" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold text-gray-800">Daily Quotes</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
          <div class="flex justify-end mb-4">
            <a-button type="primary" @click="fetchQuotes" :loading="loading">
              Refresh Quotes
            </a-button>
          </div>

          <a-table
            :columns="columns"
            :data-source="quotes"
            :loading="loading"
            row-key="q"
            bordered
          />
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
