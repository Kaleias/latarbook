<aside class="sidebar">
  <nav class="sidebar-content">
    {{ $slot }}
  </nav>
</aside>

<style>

  :root {
    --bg-color: #0D1117;
    --sec-bg-color: #171B23;
    --text-color: #C4C4C4;
    --main-color: #254AB9;
    --accent-color: #58a6ff;
    --error-color: #f85149;
    --muted-color: #8b949e;
    --lined-color: #2E3545;
  }

  .sidebar{
    position:sticky;
    background: var(--sec-bg-color);
    top: 0;
    left: 0;
    height: 100vh;
    width: 16rem;
    z-index:2;
    overflow-y: auto;
    border-right: 1px solid var(--lined-color);
  }

  .sidebar-content{
    /* margin-right: 16rem; */
    color: var(--text-color);
    background: var(--sec-bg-color);
  }

</style>