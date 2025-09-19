export function submenuToggle() {
  const menuItems = document.querySelectorAll(".hidden-menu");
  const icon = document.getElementById("toggleIcon");

  menuItems.forEach((item) => {
    item.style.display = menuExpanded ? "none" : "block";
  });

  icon.className = menuExpanded ? "fa fa-ellipsis-v" : "fa fa-close";
  menuExpanded = !menuExpanded;
}
