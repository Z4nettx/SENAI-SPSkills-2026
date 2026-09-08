<script setup>
import {ref} from "vue";

const imageUploads = ref([]);

const handleDrop = (e) => {
  const files = Array.from(e.dataTransfer.files);
  processImages(files);
}
const processImages = (files) => {
  files.forEach(file => {
    const uploadItem = ref({
      name: file.name,
      progress: 0,
      src: null,
      completed: false,
    });
    imageUploads.value.push(uploadItem);

    const reader = new FileReader();

    reader.onprogress = (e) => {
      if (e.lengthComputable) {
        uploadItem.value.progress = Math.round((e.loaded/e.total) * 100);
      }
    };
    reader.onload = (e) => {
      uploadItem.value.src = e.target.result;
      uploadItem.value.completed = true;
    }
    reader.readAsDataURL(file);
  });
}

</script>

<template>
  <main>
    <section id="dropzone" @dragover.prevent @dragenter.prevent @drop.prevent="handleDrop">
      <p>Arraste suas imagens aqui:</p>
    </section>
    <section class="progress-container">
      <div v-for="(item, index) in imageUploads" :key="item" class="progress-file">
        <p>{{item?.value.name}}</p>
        <span>
          <progress :value="item?.value.progress" max="100"></progress>
          Download: {{item?.value.progress}}
        </span>
        <img :src="item?.value.src" alt="" height="100">
      </div>
    </section>
  </main>
</template>
