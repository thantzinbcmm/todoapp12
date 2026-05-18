{{-- resources/js/components/Tasks/TaskEdit.vue --}}
<template>
  <div class="task-edit-container">
    <h2>{{ task ? 'タスク編集' : '新規タスク作成' }}</h2>
    <form @submit.prevent="saveTask">
      <div class="form-group">
        <label for="task_name">タスク名</label>
        <input type="text" v-model="form.task_name" id="task_name" required maxlength="255" />
      </div>

      <div class="form-group">
        <label for="category">カテゴリ</label>
        <select v-model="form.category_id" id="category">
          <option :value="null">----</option>
          <option v-for="category in categories" :key="category.category_id" :value="category.category_id">{{ category.category_name }}</option>
        </select>
      </div>

      <div class="form-group">
        <label for="tags">タグ</label>
        <select v-model="form.tag_ids" id="tags" multiple>
          <option v-for="tag in tags" :key="tag.tag_id" :value="tag.tag_id">{{ tag.tag_name }}</option>
        </select>
      </div>

      <button type="submit">保存</button>
      <button type="button" @click="$emit('close')">キャンセル</button>
    </form>
    <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  props: {
    task: {
      type: Object,
      default: null,
    },
  },
  data() {
    return {
      form: {
        task_name: '',
        category_id: null,
        tag_ids: [],
      },
      categories: [],
      tags: [],
      errorMessage: '',
    };
  },
  methods: {
    async fetchCategories() {
      // API未実装にて同じくダミーデータ対応
      this.categories = [
        { category_id: 1, category_name: 'カテゴリA' },
        { category_id: 2, category_name: 'カテゴリB' },
        { category_id: 3, category_name: 'カテゴリC' },
      ];
    },
    async fetchTags() {
      try {
        const token = localStorage.getItem('token');
        const res = await axios.get('/api/tags', {
          headers: { Authorization: `Bearer ${token}` },
        });
        this.tags = res.data;
      } catch {
        // ダミーデータ
        this.tags = [
          { tag_id: 1, tag_name: '重要' },
          { tag_id: 2, tag_name: '緊急' },
          { tag_id: 3, tag_name: 'オプション' },
        ];
      }
    },
    async saveTask() {
      this.errorMessage = '';
      if (!this.form.task_name) {
        this.errorMessage = 'タスク名は必須です。';
        return;
      }

      try {
        const token = localStorage.getItem('token');
        if (this.task) {
          await axios.put(`/api/tasks/${this.task.task_id}`, this.form, {
            headers: { Authorization: `Bearer ${token}` },
          });
        } else {
          await axios.post('/api/tasks', this.form, {
            headers: { Authorization: `Bearer ${token}` },
          });
        }
        this.$emit('saved');
      } catch (error) {
        if (error.response && error.response.data.error) {
          this.errorMessage = error.response.data.error;
        } else {
          this.errorMessage = '保存中にエラーが発生しました。';
        }
      }
    },
    initializeForm() {
      if (this.task) {
        this.form.task_name = this.task.task_name;
        this.form.category_id = this.task.category_id || null;
        this.form.tag_ids = this.task.tags ? this.task.tags.map(t => t.tag_id) : [];
      } else {
        this.form = {
          task_name: '',
          category_id: null,
          tag_ids: [],
        };
      }
    },
  },
  async created() {
    await this.fetchCategories();
    await this.fetchTags();
    this.initializeForm();
  },
  watch: {
    task() {
      this.initializeForm();
    },
  },
};
</script>

<style scoped>
.error-message {
  color: red;
  margin-top: 10px;
}
.form-group {
  margin-bottom: 1em;
}
</style>