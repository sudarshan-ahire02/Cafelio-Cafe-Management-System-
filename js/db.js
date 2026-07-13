// Local DB API wrapper

const DB = {
  async init() {},

  async  getUsers() { return await Ajax.request('users.php') || []; },
  async getUserById(id) { 
    return await Ajax.request(`users.php?id=${id}`); 
  },
  async getUserByUsername(username) {
    const users = await this.getUsers();
    return users.find(x => x.username === username) || null;
  },
  async createUser(data) {
    return await Ajax.request('users.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
  },
  async updateUser(id, data) {
    return await Ajax.request(`users.php?id=${id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
  },
  async deleteUser(id) {
    return await Ajax.request(`users.php?id=${id}`, { method: 'DELETE' });
  },

  async getMenu() { return await Ajax.request('menu.php') || []; },
  async getMenuById(id) { return await Ajax.request(`menu.php?id=${id}`); },
  async getCategories() { 
    const menu = await this.getMenu();
    return [...new Set(menu.map(m => m.category))]; 
  },
  async createMenuItem(data) {
    const isFormData = data instanceof FormData;
    const options = { method: 'POST' };
    if (isFormData) {
      options.body = data;
    } else {
      options.headers = { 'Content-Type': 'application/json' };
      options.body = JSON.stringify(data);
    }
    return await Ajax.request('menu.php', options);
  },
  async updateMenuItem(id, data) {
    const isFormData = data instanceof FormData;
    const options = { method: 'PUT' };
    if (isFormData) {
      options.method = 'POST';
      data.append('_method', 'PUT');
      options.body = data;
    } else {
      options.headers = { 'Content-Type': 'application/json' };
      options.body = JSON.stringify(data);
    }
    return await Ajax.request(`menu.php?id=${id}`, options);
  },
  async deleteMenuItem(id) {
    return await Ajax.request(`menu.php?id=${id}`, { method: 'DELETE' });
  },

  async getCustomers() { return await Ajax.request('customers.php') || []; },
  async getCustomerById(id) { return await Ajax.request(`customers.php?id=${id}`); },
  async createCustomer(data) {
    return await Ajax.request('customers.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
  },
  async updateCustomer(id, data) {
    return await Ajax.request(`customers.php?id=${id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
  },
  async deleteCustomer(id) {
    return await Ajax.request(`customers.php?id=${id}`, { method: 'DELETE' });
  },

  async getOrders() { return await Ajax.request('orders.php') || []; },
  async getOrderById(id) { 
    const orders = await this.getOrders();
    return orders.find(o => parseInt(o.id) === parseInt(id)) || null; 
  },
  async getOrdersByStatus(status) {
    return await Ajax.request(`orders.php?status=${status}`) || [];
  },
  async getTodaysOrders() {
    return await Ajax.request('orders.php?action=today') || [];
  },
  async createOrder(data) {
    return await Ajax.request('orders.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
  },
  async updateOrderStatus(id, status) {
    return await Ajax.request(`orders.php?id=${id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ status })
    });
  },
  async deleteOrder(id) {
    return await Ajax.request(`orders.php?id=${id}`, { method: 'DELETE' });
  },

  async getDashboardStats() {
    return await Ajax.request('analytics.php?action=dashboardStats');
  },
  async getTopItems(limit = 5) {
    return await Ajax.request(`analytics.php?action=topItems&limit=${limit}`) || [];
  },
  async getWeeklyRevenue() {
    return await Ajax.request('analytics.php?action=weeklyRevenue') || [];
  },
  async getCategoryBreakdown() {
    return await Ajax.request('analytics.php?action=categoryBreakdown') || [];
  }
};
