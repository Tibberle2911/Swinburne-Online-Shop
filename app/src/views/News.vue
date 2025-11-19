<template>
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold">Latest News</h2>
    </div>

    <!-- category, date, title, and content filters -->
    <div class="row g-3 align-items-end mb-4">
      <div class="col-md-3">
        <label class="form-label">Category</label>
        <select v-model="categoryFilter" class="form-select">
          <option value="">All</option>
          <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">Date</label>
        <input 
          type="date" 
          v-model="dateFilter" 
          class="form-control"
        />
      </div>

      <div class="col-md-3">
        <label class="form-label">Title</label>
        <input 
          v-model="titleFilter" 
          type="text" 
          class="form-control" 
          placeholder="Search title..."
        />
      </div>

      <div class="col-md-3">
        <label class="form-label">Content</label>
        <input 
          v-model="contentFilter" 
          type="text" 
          class="form-control" 
          placeholder="Search content..."
        />
      </div>
    </div>

    <!-- News content -->
    <div v-if="paginatedNews.length" class="row row-cols-1 g-4">
      <div v-for="item in paginatedNews" :key="item.id" class="col">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h5 class="card-title mb-1">{{ item.title }}</h5>
            <div class="text-muted mb-2 small">
              {{ item.date }} • {{ item.category }}
            </div>
            <p class="card-text">{{ item.content }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- No news found message -->
    <div v-else class="text-center my-5">
      <p class="text-muted">No news articles match your filters.</p>
    </div>

    <!-- Pagination -->
    <v-pagination
      v-model="page"
      :length="totalPages"
      :total-visible="5"
      color="danger"
      class="my-4 justify-content-center"
    />
  </div>
</template>


<script>
import newsData from '../assets/news.json'; // Importing news data from a JSON file
import { VPagination } from 'vuetify/components';

export default {
  name: 'News',
  components: {
    VPagination
  },
  data() {
    return {
      categoryFilter: '',
      dateFilter: '',
      titleFilter: '',
      contentFilter: '',
      page: 1,
      perPage: 10,
    };
  },
  computed: {

    // Extract unique categories from the news data
    categories() {
      const allCategories = newsData.map(n => n.category);
      return [...new Set(allCategories)];
    },

    // Filtered news based on the selected filters
    filteredNews() {
      return newsData.filter(n => {
        const matchCategory = this.categoryFilter ? n.category === this.categoryFilter : true;
        const matchDate = this.dateFilter ? n.date === this.dateFilter : true;
        const matchTitle = this.titleFilter ? n.title.toLowerCase().includes(this.titleFilter.toLowerCase()) : true;
        const matchContent = this.contentFilter ? n.content.toLowerCase().includes(this.contentFilter.toLowerCase()) : true;
        return matchCategory && matchDate && matchTitle && matchContent;
      });
    },

    // Calculate total pages based on filtered news and items per page
    totalPages() {
      return Math.ceil(this.filteredNews.length / this.perPage);
    },
    paginatedNews() {
      const start = (this.page - 1) * this.perPage;
      return this.filteredNews.slice(start, start + this.perPage);
    }
  },

  // Reset page to 1 when any filter changes
  watch: {
    categoryFilter() {
      this.page = 1;
    },
    dateFilter() {
      this.page = 1;
    },
    titleFilter() {
      this.page = 1;
    },
    contentFilter() {
      this.page = 1;
    }
  }
};
</script>