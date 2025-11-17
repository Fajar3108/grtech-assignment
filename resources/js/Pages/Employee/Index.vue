<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, router, Form, usePage, useForm } from "@inertiajs/vue3";
import { ref, createVNode, reactive } from "vue";
import FormCompany from "./Partials/Form.vue";
import { Modal } from "ant-design-vue";
import { ExclamationCircleOutlined, SearchOutlined } from "@ant-design/icons-vue";
import dayjs from "dayjs";

defineProps({
  employees: {
    type: Object,
  },
  companies: Array,
  filters: {
    type: Object,
    default: () => ({}),
  },
});

const props = usePage().props;

const formEdit = useForm({
  first_name: "",
  last_name: "",
  company_id: "",
  email: "",
  phone: "",
});

const isEditOpen = ref(false);
const isDeleteOpen = ref(false);
const isCompanyDetailOpen = ref(false);

const selectedCompany = reactive({})

const dateRange = ref(
  props.filters.start_date && props.filters.end_date
    ? [
        dayjs(props.filters.start_date),
        dayjs(props.filters.end_date),
      ]
    : null
);

const filters = reactive({
  first_name: props.filters.first_name || "",
  last_name: props.filters.last_name || "",
  email: props.filters.email || "",
  company: props.filters.company || "",
});

const filterDateRange = () => {
    if (!dateRange.value || dateRange.value.length !== 2) return;

    const [start, end] = dateRange.value;

    router.get(
        route("employee.index"),
        {
            ...filters,
            start_date: start.format("YYYY-MM-DD"),
            end_date: end.format("YYYY-MM-DD"),
        },
        { preserveState: true, replace: true }
    );
}

const resetDateRange = () => {
    dateRange.value = null;

    router.get(
        route("employee.index"),
        {
            ...filters,
        },
        { preserveState: true, replace: true }
    );
}

const columns = [
  {
    title: "First Name",
    dataIndex: "first_name",
    key: "first_name",
    customFilterDropdown: true,
    onFilterDropdownOpenChange: visible => {
      if (visible) {
        setTimeout(() => {
          firstNameInput.value.focus();
        }, 100);
      }
    },
  },
  {
    title: "Last Name",
    dataIndex: "last_name",
    key: "last_name",
    customFilterDropdown: true,
    onFilterDropdownOpenChange: visible => {
      if (visible) {
        setTimeout(() => {
          lastNameInput.value.focus();
        }, 100);
      }
    },
  },
  {
    title: "Company",
    dataIndex: "company",
    key: "company",
    customFilterDropdown: true,
    onFilterDropdownOpenChange: visible => {
      if (visible) {
        setTimeout(() => {
          companyInput.value.focus();
        }, 100);
      }
    },
  },
  {
    title: "Email",
    dataIndex: "email",
    key: "email",
    customFilterDropdown: true,
    onFilterDropdownOpenChange: visible => {
      if (visible) {
        setTimeout(() => {
          emailInput.value.focus();
        }, 100);
      }
    },
  },
  {
    title: "Phone",
    dataIndex: "phone",
    key: "phone",
  },
  {
    title: "Action",
    key: "action",
  },
];

const goToPage = (page) => {
  router.get(route("employee.index"), { page }, { preserveState: true });
};

const showEditModal = (record) => {
  isEditOpen.value = true;

  Object.assign(formEdit, record)
};

const submitEdit = () => {
  router.post(route("employee.update", formEdit.id), {
    ...formEdit,
     _method: 'put',
  }, {
    onSuccess: () => {
      isEditOpen.value = false;
      formEdit.reset();
    },
    onError: (err) => formEdit.setError(err)
  });
};

const deleteEmployee = (id) => {
  Modal.confirm({
    title: "Are you sure?",
    icon: createVNode(ExclamationCircleOutlined),
    onOk() {
      router.delete(route("employee.destroy", id));
    },
  });
};

const showCompanyDetail = (company) => {
    isCompanyDetailOpen.value = true;
    Object.assign(selectedCompany, company);
}

const handleSearch = (selectedKeys, confirm, dataIndex) => {
  confirm();

  filters[dataIndex] = selectedKeys[0] || "";

  router.get(
    route("employee.index"),
    {
      ...filters,
      start_date: dateRange.value?.[0]?.format("YYYY-MM-DD"),
      end_date: dateRange.value?.[1]?.format("YYYY-MM-DD"),
    },
    { preserveState: true, replace: true }
  );
};

const handleReset = (clearFilters, dataIndex) => {
  clearFilters({ confirm: true });

  filters[dataIndex] = "";

  router.get(
    route("employee.index"),
    {
      ...filters,
      start_date: dateRange.value?.[0]?.format("YYYY-MM-DD"),
      end_date: dateRange.value?.[1]?.format("YYYY-MM-DD"),
    },
    { preserveState: true, replace: true }
  );
};
</script>

<template>
  <Head title="Company" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
          Employee
        </h2>

        <a-button type="primary" :href="route('employee.create')">
          Add New Employee
        </a-button>
      </div>
    </template>

    <a-modal v-model:open="isEditOpen" title="Edit Company" :footer="null">
      <FormCompany
        :action="route('company.update', formEdit.id)"
        @submit="submitEdit"
        :form="formEdit"
        className="bg-white pt-4"
        :companies="companies"
      />
    </a-modal>

    <a-modal v-model:open="isCompanyDetailOpen" title="Detail Company" :footer="null">
      <a-descriptions title="" bordered :column="1">
        <a-descriptions-item label="Name">{{selectedCompany.name}}</a-descriptions-item>
        <a-descriptions-item label="Email">{{selectedCompany.email}}</a-descriptions-item>
        <a-descriptions-item label="Website">
            <a :href="selectedCompany.website" target="_blank">{{selectedCompany.website}}</a>
        </a-descriptions-item>
        <a-descriptions-item label="Logo">
            <a-avatar
                :size="64"
                shape="square"
                v-if="selectedCompany.logo"
                :src="`/storage/${selectedCompany.logo}`"
            />
        </a-descriptions-item>
      </a-descriptions>
    </a-modal>

    <div class="py-12">
      <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
        <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8">
          <div class="flex gap-3 w-full">
            <a-space direction="vertical" :size="12" class="mb-3">
              <a-range-picker v-model:value="dateRange" />
            </a-space>
            <a-button type="primary" @click="filterDateRange">Filter</a-button>
            <a-button @click="resetDateRange">Reset Date</a-button>
          </div>
          <a-alert
            message="Success"
            :description="$page.props.flash?.success"
            v-if="$page.props.flash?.success"
            class="mb-5"
            type="success"
            banner
            closable
          />
          <a-table
            :columns="columns"
            :data-source="employees.data"
            row-key="id"
            bordered
            :pagination="{
              current: employees.current_page,
              pageSize: employees.per_page,
              total: employees.total,
              onChange: (page) => goToPage(page),
            }"
          >
            <template #customFilterDropdown="{ setSelectedKeys, selectedKeys, confirm, clearFilters, column }">
                <div style="padding: 8px">
                    <a-input
                      ref="searchInput"
                      :placeholder="`Search ${column.dataIndex}`"
                      :value="selectedKeys[0]"
                      style="width: 188px; margin-bottom: 8px; display: block"
                      @change="e => setSelectedKeys(e.target.value ? [e.target.value] : [])"
                      @pressEnter="handleSearch(selectedKeys, confirm, column.dataIndex)"
                    />
                    <a-button
                    type="primary"
                    size="small"
                    style="width: 90px; margin-right: 8px"
                    @click="handleSearch(selectedKeys, confirm, column.dataIndex)"
                    >
                      Search
                    </a-button>
                    <a-button size="small" style="width: 90px" @click="handleReset(clearFilters, column.dataIndex)">
                      Reset
                    </a-button>
                </div>
            </template>
            <template #customFilterIcon="{ filtered }">
              <search-outlined :style="{ color: filtered ? '#108ee9' : undefined }" />
            </template>
            <template #bodyCell="{ column, record }">
              <template v-if="column.key === 'company'">
                <a-button @click="() => showCompanyDetail(record.company)">
                    {{ record.company.name }}
                </a-button>
              </template>
              <template v-else-if="column.key === 'action'">
                <a-button
                  type="link"
                  html-type="submit"
                  danger
                  @click="() => deleteEmployee(record.id)"
                  >Delete</a-button
                >
                <a-divider type="vertical" />
                <a-button
                  type="link"
                  html-type="button"
                  @click="() => showEditModal(record)"
                  >Edit</a-button
                >
              </template>
            </template>
          </a-table>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
