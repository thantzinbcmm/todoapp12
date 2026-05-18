{{-- resources/js/components/TaskRecords/TaskRecordEdit.vue --}}
<template>
  <div class="task-record-edit-container">
    <h2>{{ record ? '記録編集' : '新規記録作成' }}</h2>

    <p>タスク名: {{ task ? task.task_name : '' }}</p>

    <form @submit.prevent="saveRecord">
      <div class="form-group">
        <label for="record_date">記録日付</label>
        <input type="date" v-model="form.record_date" id="record_date" required />
      </div>

      <div class="form-group">
        <label for="content">内容</label>
        <textarea v-model="form.content" id="content" rows="5"></textarea>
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
    record: {
      type: Object,
      default: null,
    },
    task: {
      type: Object,
      default: null,
    },
  },
  data() {
    return {
      form: {
        record_date: '',
        content: '',
      },
      errorMessage: '',
    };
  },
  methods: {
    async saveRecord() {
      this.errorMessage = '';
      if (!this.form.record_date) {
        this.errorMessage = '記録日付は必須です。';
        return;
      }
      try {
        const token = localStorage.getItem('token');
        if (this.record) {
          await axios.put(`/api/task_records/${this.record.record_id}`, this.form, {
            headers: { Authorization: `Bearer ${token}` },
          });
        } else {
          // 新規作成にはtask_id必要
          if (!this.task || !this.task.task_id) {
            this.errorMessage = 'タスクが選択されていません。';
            return;
          }
          await axios.post('/api/task_records', {
            task_id: this.task.task_id,
            record_date: this.form.record_date,
            content: this.form.content,
          }, {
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
      if (this.record) {
        this.form.record_date = this.record.record_date;
        this.form.content = this.record.content || '';
      } else if (this.task) {
        // デフォルトに今日の日付セット
        this.form.record_date = new Date().toISOString().substr(0, 10);
        this.form.content = '';
      }
    },
  },
  created() {
    this.initializeForm();
  },
  watch: {
    record() {
      this.initializeForm();
    },
    task() {
      if (!this.record) this.initializeForm();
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