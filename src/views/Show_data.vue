<template>
    <div class="container mt-4">
      <!-- หัวข้อหน้า -->
      <h2 class="mb-3">แสดงข้อมูลสินค้า</h2>
      
      <!-- ตารางแสดงข้อมูลลูกค้า -->
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>

            <th>รหัสสินค้า</th>
            <th>ชื่อสินค้า</th>
            <th>ราคา</th>
            <th>คำอธิบายสินค้า</th>
            <th>จำนวน</th>
          </tr>
        </thead>
  
        <tbody>
          <!-- วนลูปข้อมูล customers -->
          <tr v-for="item in products" :key="item.id">
          <td>{{ item.id}}</td>
          <td>{{ item.name }}</td>
          <td>{{ item.price }}</td>
          <td>{{ item.description }}</td> 
          <td>{{ item.num }}</td>
          </tr>
        </tbody>
      </table>
  
      <!-- Loading: แสดงระหว่างรอข้อมูล -->
      <div v-if="loading" class="text-center">
        <p>กำลังโหลดข้อมูล...</p>
      </div>
  
      <!-- Error: แสดงเมื่อเกิดข้อผิดพลาด -->
      <div v-if="error" class="alert alert-danger">
        {{ error }}
      </div>
    </div>
  </template>
  
  <script setup>
import { ref, onMounted } from 'vue'

const products = ref([])
const loading = ref(true)
const error = ref(null)

onMounted(async () => {
  try {
    const res = await fetch('http://localhost/VUE_FINAL_68701996/php_api/show_product.php')
    products.value = await res.json()
  } catch (err) {
    error.value = 'โหลดข้อมูลไม่สำเร็จ'
  } finally {
    loading.value = false
  }
})
</script>

<style lang="">

</style>