<template>
 <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg p-4">
                    <h2 class="text-center mb-4">เพิ่มข้อมูลสินค้า</h2>

        <form @submit.prevent="addCustomer">

          <div class="mb-3">
            <label class="form-label">ชื่อสินค้า</label>
            <input type="text" class="form-control"
              v-model="form.name" placeholder="ชื่อสินค้า" required>
          </div>

          <div class="mb-3">
            <label class="form-label">ราคา</label>
            <input type="VARCHAR" class="form-control"
              v-model="form.price" placeholder="ราคา" required>
          </div>

          <div class="mb-3">
            <label class="form-label">คำอธิบายสินค้า</label>
            <input type="text" class="form-control"
              v-model="form.description" placeholder="คำอธิบายสินค้า" required>
          </div>

          <div class="mb-3">
            <label class="form-label">จำนวน</label>
            <input type="int" class="form-control"
              v-model="form.num" placeholder="จำนวน" required>
          </div>

          <button type="submit" class="btn btn-success w-100">
            บันทึก
          </button>

        </form>

        <!-- แสดงผล -->
        <div v-if="message" class="alert mt-3"
             :class="status === 'success' ? 'alert-success' : 'alert-danger'">
          {{ message }}
        </div>

      </div>
    </div>
  </div>
 </div>
</template>

<script setup>
import { reactive, ref, computed } from 'vue'

const form = reactive({ id: '', name: '', description: '', price: '', num: ''})
const loading = ref(false)
const alert = reactive({ message: '', type: '' })

const alertClass = computed(() => {
  return alert.type === 'success' ? 'alert-success' : 'alert-danger'
})

async function addCustomer() {
  alert.message = ''
  alert.type = ''
  loading.value = true

  try {
    const response = await fetch('http://localhost/VUE_FINAL_68701996/php_api/add_product.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        id: form.id,
        name: form.name,
        description: form.description,
        price: form.price,
        num: form.num
      })
    })

    const data = await response.json()

    if (data.status === 'success') {
      alert.message = data.message || 'เพิ่มพนักงานสำเร็จ'
      alert.type = 'success'
      form.id = ''
      form.name = ''
      form.description = ''
      form.price = ''
      form.num = ''
    } else {
      alert.message = data.message || 'เกิดข้อผิดพลาดในการบันทึก'
      alert.type = 'error'
    }
  } catch (err) {
    alert.message = 'Network error: ' + err.message
    alert.type = 'error'
  } finally {
    loading.value = false
  }
}
</script>
