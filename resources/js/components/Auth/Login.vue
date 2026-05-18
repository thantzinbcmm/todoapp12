{{-- resources/js/components/Auth/Login.vue --}}
<template>
  <div class="login-container">
    <h2>ログイン</h2>
    <form @submit.prevent="submitLogin">
      <div class="form-group">
        <label for="email">メールアドレス</label>
        <input type="email" v-model="email" id="email" required/>
      </div>

      <div class="form-group">
        <label for="password">パスワード</label>
        <input type="password" v-model="password" id="password" required/>
      </div>

      <button type="submit">ログイン</button>
    </form>
    <p>
      アカウントをお持ちでない方は
      <router-link to="/register">アカウント作成へ</router-link>
    </p>
    <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'Login',
  data() {
    return {
      email: '',
      password: '',
      errorMessage: '',
    };
  },
  methods: {
    async submitLogin() {
      this.errorMessage = '';
      try {
        const response = await axios.post('/api/login', {
          email: this.email,
          password: this.password,
        });
        // トークン保存
        localStorage.setItem('token', response.data.token);
        this.$router.push('/tasks');
      } catch (error) {
        if (error.response && error.response.data.error) {
          this.errorMessage = error.response.data.error;
        } else {
          this.errorMessage = 'ログイン中にエラーが発生しました。';
        }
      }
    },
  },
};
</script>

<style scoped>
.login-container {
  max-width: 400px;
  margin: auto;
  padding: 1rem;
}
.error-message {
  color: red;
}
</style>