<template>
  <div class="container py-5">
    <!-- Header Section -->
    <div class="mb-4">
      <h2 class="fw-bold">🛍️ Explore Our Products</h2>
      <p class="lead text-muted">
        Discover amazing deals and a seamless shopping experience at Swinburne Online Shop.
        <br />
        <strong>To order</strong>, email 
        <a href="mailto:104763860@student.swin.edu.au">104763860@student.swin.edu.au</a> 
        with the product title and image attached.
      </p>
    </div>

    <!-- Filter Section -->
    <div class="card shadow-sm p-3 mb-4 bg-light rounded">
      <div class="row gy-3">

        <!-- Search Bar -->
        <div class="col-md-6">
          <input
            v-model="searchTerm"
            @input="applyFilters"
            placeholder="🔍 Search by title or description..."
            class="form-control"
          />
        </div>

        <!-- Price Filter -->
        <div class="col-md-3">
          <input
            type="number"
            v-model.number="priceMin"
            @input="applyFilters"
            class="form-control"
            placeholder="Min Price ($)"
            min="0"
          />
        </div>
        <div class="col-md-3">
          <input
            type="number"
            v-model.number="priceMax"
            @input="applyFilters"
            class="form-control"
            placeholder="Max Price ($)"
            min="0"
          />
        </div>

        <!-- Category Filter -->
        <div class="col-md-4 mt-2">
          <select v-model="selectedCategory" @change="applyFilters" class="form-select">
            <option value="">All Categories</option>
            <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Product Grid -->
    <div class="row g-4">
      <div
        v-for="item in paginatedItems"
        :key="item.id"
        class="col-md-6 col-lg-4"
      >
        <div
          class="card h-100 shadow-sm border-0 cursor-pointer"
          @click="selectItem(item)"
          data-bs-toggle="modal"
          data-bs-target="#itemModal"
        >
          <img
            :src="item.images[0]"
            class="card-img-top"
            alt="Product image"
            style="object-fit: cover; height: 200px;"
          />
          <div class="card-body d-flex flex-column">
            <h5 class="card-title" v-html="highlightText(item.title)"></h5>
            <p class="card-text" v-html="highlightText(item.description)"></p>
            <p class="fw-bold text-danger">${{ item.price }}</p>
            <small class="text-muted mb-2">Category: {{ item.category?.slug || 'N/A' }}</small>
            <small class="text-muted">Updated: {{ formatDate(item.updatedAt) }}</small>
          </div>
        </div>
      </div>
    </div>

    <!-- Product Modal -->
    <div class="modal fade" id="itemModal" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content" v-if="selectedItem">
          <div class="modal-header">
            <h5 class="modal-title">{{ selectedItem.title }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <img
              :src="selectedItem.images[0]"
              class="img-fluid mb-3"
              alt="Selected Product"
            />
            <p>{{ selectedItem.description }}</p>
            <p class="fw-bold text-danger">${{ selectedItem.price }}</p>
            <small class="text-muted d-block">Category: {{ selectedItem.category?.slug || 'N/A' }}</small>
            <small class="text-muted">Updated: {{ formatDate(selectedItem.updatedAt) }}</small>

            <!-- Like & Comment Section -->
            <div v-if="currentUserId" class="mt-4">
              <!-- Like Button - will display to login user only -->
              <div>
                <button
                  class="btn btn-outline-danger btn-sm me-2"
                  :class="{ active: likes[selectedItem.id] }"
                  @click="toggleLike(selectedItem.id)"
                >
                  <!-- based on the ItemID to define, the button is Unlike or Like -->
                  ❤️ {{ likes[selectedItem.id] ? 'Unlike' : 'Like' }}
                </button>
                <span>{{ likeCounts[selectedItem.id] || 0 }} Likes</span>
              </div>

              <!-- Comments -->
              <div class="mt-3">
                <h6 class="fw-semibold">Comments</h6>
                <!-- Comment section - will display to login user only -->
                <div v-if="comments[selectedItem.id]?.length">
                  <div
                    v-for="comment in comments[selectedItem.id]"
                    :key="comment.id"
                    class="border rounded p-2 mb-2 bg-light"
                  >
                    <strong>{{ comment.username }}</strong>:
                    <span v-if="!isEditingComment(comment.id)">
                      {{ comment.text }}
                    </span>
                    <input
                      v-else
                      v-model="editingCommentText"
                      class="form-control mt-1"
                  />


                  <div class="mt-1">
                      <!-- The edit button is displayed only if the login user created that comment -->
                      <button
                        v-if="comment.user_id == currentUserId && !isEditingComment(comment.id)"
                        class="btn btn-sm btn-link p-0 me-2"
                        @click="startEditComment(comment.id, comment.text)"
                      >Edit</button>

                      <!-- Edit Controler -->
                      <button
                        v-if="isEditingComment(comment.id)"
                        class="btn btn-sm btn-success me-2"
                        @click="saveEditComment(comment.id)"
                      >Save</button>
                      <button
                        v-if="isEditingComment(comment.id)"
                        class="btn btn-sm btn-secondary me-2"
                        @click="cancelEditComment"
                      >Cancel</button>

                      <!-- The remove button is displayed only if the login user created that comment -->
                      <button
                        v-if="comment.user_id == currentUserId"
                        class="btn btn-sm btn-link text-danger p-0"
                        @click="deleteComment(comment.id, selectedItem.id)"
                      >Delete</button>
                    </div>
                  </div>
                </div>
                <div v-else>
                  <em class="text-muted">No comments yet.</em>
                </div>

                <!-- Add Comment box -->
                <div class="mt-2">
                  <input
                    type="text"
                    v-model="newComments[selectedItem.id]"
                    class="form-control"
                    placeholder="Add a comment..."
                    @keyup.enter="addComment(selectedItem.id)"
                  />
                  <button
                    class="btn btn-primary btn-sm mt-2"
                    @click="addComment(selectedItem.id)"
                  >
                    Post Comment
                  </button>
                </div>
              </div>
            </div>

            <!-- If Not Logged In -->
            <div v-else class="alert alert-warning mt-3">
              Please <strong>log in</strong> to like or comment.
            </div>
          </div>
        </div>
      </div>
    </div>


    <!-- Pagination -->
    <v-pagination
      v-model="page"
      :length="totalPages"
      :total-visible="5"
      color="danger"
      class="my-5"
    />
  </div>
</template>


<script>
import { VPagination } from 'vuetify/components';

export default {
  name: 'ContentList',
  components: { VPagination },
  data() {
    return {
      items: [],
      filteredItems: [],
      searchTerm: '',
      priceMin: null,
      priceMax: null,
      selectedCategory: '',
      categories: [],

      // Pagination
      page: 1,
      perPage: 6,

      // Likes and Comments
      likes: {},
      likeCounts: {},
      comments: {},
      newComments: {},
      editingCommentId: null,
      editingCommentText: '',

      // Modal state
      selectedItem: null,
      activeTab: "description",

      // User state
      currentUserId: localStorage.getItem('currentUserId') || null,  // Dynamic current user ID
      username: localStorage.getItem('username') || null,
    };
  },

  // Computed properties for pagination
  computed: {
    totalPages() {
      return Math.ceil(this.filteredItems.length / this.perPage);
    },
    paginatedItems() {
      const start = (this.page - 1) * this.perPage;
      return this.filteredItems.slice(start, start + this.perPage);
    },
  },

  // Watch for changes in search term, price, or category to apply filters
  watch: {
    filteredItems() {
      this.page = 1;
    },
  },

  // Fetch content when the component is created
  mounted() {
    this.fetchContent();
  },

  methods: {
    // Select an item to display in the modal
    selectItem(item) {
      this.selectedItem = item;
      this.activeTab = "description";
    },

    // Highlight search terms in text
    highlightText(text) {
      const term = this.searchTerm.trim();
      if (!term) return text;

      const matchTerm = new RegExp(`(${term})`, 'i');

      return text.replace(matchTerm, '<span class="bg-info">$1</span>');
    },

    // Fetch products from the external API
    fetchContent() {
      fetch('https://api.escuelajs.co/api/v1/products')
        .then((res) => res.json())
        .then((data) => {
          this.items = data;

          // Extract unique categories
          const catSet = new Set();
          data.forEach((item) => {
            if (item.category && item.category.slug) {
              catSet.add(item.category.slug);
            }
          });
          this.categories = Array.from(catSet).sort();

          this.filteredItems = data;

          data.forEach(item => {
            this.fetchLikes(item.id);
            this.fetchComments(item.id);
            this.newComments[item.id] = '';
          });
        })
        .catch((err) => {
          console.error('Fetch error:', err);
        });
    },

    // Apply filters based on search term, price range, and category
    applyFilters() {
      const term = this.searchTerm.trim().toLowerCase();

      const min = (this.priceMin !== null && this.priceMin !== '' && !isNaN(this.priceMin))
        ? this.priceMin
        : 0;

      const max = (this.priceMax !== null && this.priceMax !== '' && !isNaN(this.priceMax))
        ? this.priceMax
        : Math.max(...this.items.map(item => item.price));

      const category = this.selectedCategory;

      this.filteredItems = this.items.filter((item) => {
        const matchesText =
          item.title.toLowerCase().includes(term) ||
          item.description.toLowerCase().includes(term);

        const matchesPrice = item.price >= min && item.price <= max;

        const matchesCategory =
          !category || (item.category && item.category.slug === category);

        return matchesText && matchesPrice && matchesCategory;
      });
    },

    // Format date to a readable string
    formatDate(dateStr) {
      if (!dateStr) return 'N/A';
      const options = {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
      };
      return new Date(dateStr).toLocaleDateString(undefined, options);
    },

    // Fetch Likes from the database
    fetchLikes(contentId) {
      fetch(`https://mercury.swin.edu.au/cos30043/s104763860/Project/backend/fetch_likes.php?content_id=${contentId}&user_id=${this.currentUserId}`)
        .then(res => res.json())
        .then(data => {
          this.likes[contentId] = data.liked;
          this.likeCounts[contentId] = data.total_likes;
        })
        .catch(err => {
          this.likes[contentId] = false;
          this.likeCounts[contentId] = 0;
          console.error('Fetch likes error:', err);
        });
    },

    // Toggle like status for the current user
    toggleLike(contentId) {
      const liked = this.likes[contentId];
      const url = liked
        ? 'https://mercury.swin.edu.au/cos30043/s104763860/Project/backend/remove_like.php'
        : 'https://mercury.swin.edu.au/cos30043/s104763860/Project/backend/save_like.php';

      fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ contentId: contentId, userId: this.currentUserId }),
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            this.likes[contentId] = !liked;
            this.likeCounts[contentId] = liked
              ? Math.max((this.likeCounts[contentId] || 1) - 1, 0)
              : (this.likeCounts[contentId] || 0) + 1;
          }
        })
        .catch(err => {
          console.error(`${liked ? 'Remove' : 'Add'} like error:`, err);
        });
    },

    // Fetch comments for a specific content ID
    fetchComments(contentId) {
      fetch(`https://mercury.swin.edu.au/cos30043/s104763860/Project/backend/fetch_comments.php?content_id=${contentId}`)
        .then(res => res.json())
        .then(data => {
          this.comments[contentId] = data;
        })
        .catch(err => {
          this.comments[contentId] = [];
          console.error('Fetch comments error:', err);
        });
    },
    
    // Add a new comment for the current user
    addComment(contentId) {
      const text = this.newComments[contentId]?.trim();
      if (!text) return;

      fetch('https://mercury.swin.edu.au/cos30043/s104763860/Project/backend/save_comment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          content_id: contentId,
          user_id: this.currentUserId,
          username: this.username, // ✅ include username
          text: text,
        }),
      })
        .then(res => res.json())
        .then(data => {
          if (data.success && data.comment) {
            if (!this.comments[contentId]) {
              this.comments[contentId] = [];
            }
            this.comments[contentId].push(data.comment);
            this.newComments[contentId] = '';
          }
        })
        .catch(err => {
          console.error('Add comment error:', err);
        });
    },

    // Delete a comment by its ID
    deleteComment(commentId, contentId) {
      fetch('https://mercury.swin.edu.au/cos30043/s104763860/Project/backend/delete_comment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          comment_id: commentId,         // ✅ match PHP naming
          user_id: this.currentUserId,   // ✅ required for SQL query
        }),
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            this.comments[contentId] = this.comments[contentId].filter(c => c.id !== commentId);
          }
        })
        .catch(err => {
          console.error('Delete comment error:', err);
        });
    },

    // Edit comment functionality
    startEditComment(commentId, text) {
      this.editingCommentId = commentId;
      this.editingCommentText = text;
    },

    // Save edited comment
    saveEditComment(commentId) {
      fetch('https://mercury.swin.edu.au/cos30043/s104763860/Project/backend/edit_comment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          commentId,
          userId: this.currentUserId,  // add userId here
          text: this.editingCommentText,
        }),
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            for (const contentId in this.comments) {
              const idx = this.comments[contentId].findIndex(c => c.id === commentId);
              if (idx !== -1) {
                this.comments[contentId][idx].text = this.editingCommentText;
                break;
              }
            }
            this.cancelEditComment();
          }
        })
        .catch(err => {
          console.error('Edit comment error:', err);
        });
    },

    // Cancel editing a comment
    cancelEditComment() {
      this.editingCommentId = null;
      this.editingCommentText = '';
    },

    // Check if a comment is being edited
    isEditingComment(commentId) {
      return this.editingCommentId === commentId;
    },
  },
};
</script>