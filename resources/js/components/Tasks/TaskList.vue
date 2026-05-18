{{-- resources/js/components/Tasks/TaskList.vue --}}
<template>
  <div class="task-list-container">
    <h2>タスク一覧</h2>
    <button @click="openNewTaskForm">新規タスク作成</button>

    <table>
      <thead>
        <tr>
          <th>タスク名</th>
          <th>カテゴリ</th>
          <th>タグ</th>
          <th>操作</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="task in tasks" :key="task.task_id">
          <td>{{ task.task_name }}</td>
          <td>{{ categoryName(task.category_id) }}</td>
          <td>
            <span v-for="tag in task.tags" :key="tag.tag_id" class="tag-item">
              {{ tag.tag_name }}
            </span>
          </td>
          <td>
            <button @click="editTask(task)">編集</button>
            <button @click="deleteTask(task.task_id)">削除</button>
            <button @click="goToRecordList(task.task_id)">記録一覧</button>
          </td>
        </tr>
      </tbody>
    </table>

    <TaskEdit v-if="showTaskEdit" :task="selectedTask" @close="closeTaskEdit" @saved="reloadTasks" />
  </div>
</template>

<script>
import axios from 'axios';
import TaskEdit from './TaskEdit.vue';

export default {
  components: { TaskEdit },
  data() {
    return {
      tasks: [],
      categories: [],
      showTaskEdit: false,
      selectedTask: null,
    };
  },
  methods: {
    async fetchTasks() {
      try {
        const token = localStorage.getItem('token');
        const response = await axios.get('/api/tasks', {
          headers: { Authorization: `Bearer ${token}` },
        });
        this.tasks = response.data;
      } catch (error) {
        alert('タスク取得時にエラーが発生しました。ログイン状態を確認してください。');
        this.$router.push('/login');
      }
    },
    async fetchCategories() {
      try {
        // API未定義のためリリース前にcategories API追加想定
        // ここでは事前にカテゴリの一覧をコンポーネントにpropsなどで渡すことを想定（要追加実装）
        // ダミーデータを入れておきます（運用環境に応じて修正してください）
        this.categories = [
          { category_id: 1, category_name: 'カテゴリA' },
          { category_id: 2, category_name: 'カテゴリB' },
          { category_id: 3, category_name: 'カテゴリC' },
        ];
      } catch (error) {
        console.error('カテゴリ取得エラー', error);
      }
    },
    categoryName(categoryId) {
      const cat = this.categories.find((c) => c.category_id === categoryId);
      return cat ? cat.category_name : '-';
    },
    openNewTaskForm() {
      this.selectedTask = null;
      this.showTaskEdit = true;
    },
    editTask(task) {
      this.selectedTask = task;
      this.showTaskEdit = true;
    },
    closeTaskEdit() {
      this.showTaskEdit = false;
      this.selectedTask = null;
    },
    reloadTasks() {
      this.fetchTasks();
      this.closeTaskEdit();
    },
    async deleteTask(taskId) {
      if (!confirm('本当にこのタスクを削除してよいですか？')) {
        return;
      }
      try {
        const token = localStorage.getItem('token');
        await axios.delete(`/api/tasks/${taskId}`, {
          headers: { Authorization: `Bearer ${token}` },
        });
        this.fetchTasks();
      } catch (error) {
        alert('タスク削除時にエラーが発生しました。');
      }
    },
    goToRecordList(taskId) {
      this.$router.push({ path: '/task_records', query: { task_id: taskId } });
    },
  },
  created() {
    this.fetchCategories();
    this.fetchTasks();
  },
};
</script>

<style scoped>
.tag-item {
  padding: 0 4px;
  border: 1px solid #888;
  border-radius: 3px;
  margin-right: 4px;
  font-size: 0.85em;
}
</style>