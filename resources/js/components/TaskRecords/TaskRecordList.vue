{{-- resources/js/components/TaskRecords/TaskRecordList.vue --}}
<template>
  <div class="task-record-list-container">
    <h2>タスク記録一覧</h2>

    <div>
      <label for="task_select">タスク選択:</label>
      <select v-model="selectedTaskId" id="task_select" @change="fetchRecords">
        <option :value="null">----</option>
        <option v-for="task in tasks" :key="task.task_id" :value="task.task_id">{{ task.task_name }}</option>
      </select>
    </div>

    <button v-if="selectedTaskId" @click="openNewRecordForm">新規記録作成</button>

    <table v-if="records.length > 0">
      <thead>
        <tr>
          <th>日付</th>
          <th>内容</th>
          <th>操作</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="record in records" :key="record.record_id">
          <td>{{ record.record_date }}</td>
          <td>{{ record.content }}</td>
          <td>
            <button @click="editRecord(record)">編集</button>
            <button @click="deleteRecord(record.record_id)">削除</button>
          </td>
        </tr>
      </tbody>
    </table>

    <p v-else>記録が存在しません。</p>

    <TaskRecordEdit v-if="showRecordEdit" :record="selectedRecord" :task="selectedTask" @close="closeRecordEdit" @saved="fetchRecords" />
  </div>
</template>

<script>
import axios from 'axios';
import TaskRecordEdit from './TaskRecordEdit.vue';

export default {
  components: { TaskRecordEdit },
  data() {
    return {
      tasks: [],
      selectedTaskId: null,
      records: [],
      showRecordEdit: false,
      selectedRecord: null,
    };
  },
  computed: {
    selectedTask() {
      return this.tasks.find(t => t.task_id === this.selectedTaskId) || null;
    },
  },
  methods: {
    async fetchTasks() {
      try {
        const token = localStorage.getItem('token');
        const res = await axios.get('/api/tasks', {
          headers: { Authorization: `Bearer ${token}` },
        });
        this.tasks = res.data;
        // クエリパラメータでtask_id指定があれば設定
        const queryTaskId = this.$route.query.task_id;
        if (queryTaskId && this.tasks.some(t => t.task_id === Number(queryTaskId))) {
          this.selectedTaskId = Number(queryTaskId);
          await this.fetchRecords();
        }
      } catch (error) {
        alert('タスク取得時にエラーが発生しました。');
        this.$router.push('/login');
      }
    },
    async fetchRecords() {
      if (!this.selectedTaskId) {
        this.records = [];
        return;
      }
      try {
        const token = localStorage.getItem('token');
        const res = await axios.get('/api/task_records', {
          headers: { Authorization: `Bearer ${token}` },
          params: { task_id: this.selectedTaskId },
        });
        this.records = res.data;
      } catch (error) {
        alert('記録取得時にエラーが発生しました。');
      }
    },
    openNewRecordForm() {
      this.selectedRecord = null;
      this.showRecordEdit = true;
    },
    editRecord(record) {
      this.selectedRecord = record;
      this.showRecordEdit = true;
    },
    closeRecordEdit() {
      this.showRecordEdit = false;
      this.selectedRecord = null;
    },
    async deleteRecord(recordId) {
      if (!confirm('本当にこの記録を削除してよいですか？')) {
        return;
      }
      try {
        const token = localStorage.getItem('token');
        await axios.delete(`/api/task_records/${recordId}`, {
          headers: { Authorization: `Bearer ${token}` },
        });
        this.fetchRecords();
      } catch (error) {
        alert('記録削除時にエラーが発生しました。');
      }
    },
  },
  created() {
    this.fetchTasks();
  },
};
</script>

<style scoped>
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 1rem;
}
th, td {
  border: 1px solid #ddd;
  padding: 8px;
}
</style>