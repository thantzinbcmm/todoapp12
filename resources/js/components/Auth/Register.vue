{{-- resources/js/components/Auth/Register.vue --}}
<template>
  <div class="register-container">
    <h2>アカウント作成</h2>
    <form @submit.prevent="submitRegister">
      <div class="form-group">
        <label for="username">ユーザー名</label>
        <input type="text" v-model="username" id="username" required maxlength="100" />
      </div>

      <div class="form-group">
        <label for="email">メールアドレス</label>
        <input type="email" v-model="email" id="email" required />
      </div>

      <div class="form-group">
        <label for="password">パスワード</label>
        <input type="password" v-model="password" id="password" required minlength="8" />
      </div>

      <div class="form-group">
        <label for="password_confirmation">パスワード確認</label>
        <input type="password" v-model="password_confirmation" id="password_confirmation" required minlength="8" />
      </div>

      <button type="submit">登録</button>
    </form>
    <p>
      既にアカウントをお持ちの方は
      <router-link to="/login">ログインへ</router-link>
    </p>
    <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'Register',
  data() {
    return {
      username: '',
      email: '',
      password: '',
      password_confirmation: '',
      errorMessage: '',
    };
  },
  methods: {
    async submitRegister() {
      this.errorMessage = '';
      if (this.password !== this.password_confirmation) {
        this.errorMessage = 'パスワードとパスワード確認が一致しません。';
        return;
      }
      try {
        await axios.post('/api/register', {
          username: this.username,
          email: this.email,
          password: this.password,
        });
        this.$router.push('/login');
      } catch (error) {
        if (error.response && error.response.data.error) {
          this.errorMessage = error.response.data.error;
        } else {
          this.errorMessage = '登録中にエラーが発生しました。';
        }
      }
    },
  },
};
</script>

<style scoped>
.register-container {
  max-width: 400px;
  margin: auto;
  padding: 1rem;
}
.error-message {
  color: red;
}
</style>