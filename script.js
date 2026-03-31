const menuData = [
  { id:1,  name:"Couscous au Mouton",   desc:"Couscous fin, mijoté avec viande de mouton, légumes de saison et bouillon épicé.", price:18, img:"https://ffcuisine.fr/wp-content/uploads/2025/04/1745397302-couscous-au-mouton-recette-traditionnelle-a-decouvrir-1024x585.jpg", category:"plats",    badge:"Best Seller", rating:4.9, reviews:284 },
  { id:2,  name:"Brik à l'Oeuf",        desc:"Crêpe croustillante farcie d'un oeuf coulant, thon, câpres et persil.",             price:6,  img:"https://assets.afcdn.com/recipe/20170531/48511_w1024h768c1cx2880cy1920.jpg",                                                          category:"entrees",  badge:"Populaire",   rating:4.8, reviews:156 },
  { id:3,  name:"Lablabi",              desc:"Soupe de pois chiches à la harissa, cumin, pain rassis et huile d'olive.",          price:8,  img:"https://www.themediterraneandish.com/wp-content/uploads/2023/02/Lablabi-recipe-4.jpg",                                               category:"soupes",   badge:null,          rating:4.7, reviews:98  },
  { id:4,  name:"Ojja Merguez",         desc:"Oeufs brouillés en sauce tomate pimentée avec des merguez grillées.",               price:14, img:"https://www.socopa.fr/wp-content/uploads/2025/03/Ojja-Merguez-Recette-Traditionnelle-Tunisienne.jpg",                               category:"plats",    badge:null,          rating:4.6, reviews:73  },
  { id:5,  name:"Fricassée Tunisienne", desc:"Sandwich de pain artisanal tunisien garni de thon, harissa, câpres, olives.",       price:5,  img:"https://www.tunisienumerique.com/wp-content/uploads/2020/03/makloub.jpg",                                                           category:"entrees",  badge:"Nouveau",     rating:4.5, reviews:42  },
  { id:6,  name:"Chorba Frik",          desc:"Soupe traditionnelle au blé vert concassé, viande d'agneau et tomates.",            price:9,  img:"https://www.amourdecuisine.fr/wp-content/uploads/2015/06/Chorba-frik.jpg",                                                          category:"soupes",   badge:null,          rating:4.8, reviews:127 },
  { id:7,  name:"Salade Mechouia",      desc:"Salade grillée de tomates, poivrons, piments, ail et thon.",                        price:10, img:"https://revistamenu.com.br/wp-content/uploads/sites/24/2025/01/mechouia.jpg",                                                        category:"entrees",  badge:null,          rating:4.7, reviews:89  },
  { id:8,  name:"Makroudh",             desc:"Gâteau semoule fourré de dattes, frit et imprégné de miel fleur d'oranger.",        price:4,  img:"https://www.bennasafi.com/media/large/1556931864_photo.makroudh.02.jpg",                                                            category:"desserts", badge:"Maison",      rating:4.9, reviews:201 },
  { id:9,  name:"Tajine Tunisien",      desc:"Gratin aux oeufs, viande hachée, fromage et persil, une institution.",               price:16, img:"https://i.pinimg.com/originals/f9/80/e1/f980e1f581aa411304e7362cf371e90e.jpg",                                                      category:"plats",    badge:null,          rating:4.6, reviews:65  },
  { id:10, name:"Baklawa",              desc:"Pâtisserie feuilletée aux pistaches et amandes, sirop de fleur d'oranger.",         price:3,  img:"https://falasteenifoodie.com/wp-content/uploads/2023/02/walnut-baklava-recipe.jpeg",                                                  category:"desserts", badge:"Populaire",   rating:4.8, reviews:178 },
  { id:11, name:"Kamounia",             desc:"Ragoût de foie de veau aux épices, cumin et tomates fraîches.",                     price:13, img:"https://voyage-tunisie.info/wp-content/uploads/2017/12/Kammounia-1-768x577.jpg",                                                     category:"plats",    badge:null,          rating:4.5, reviews:54  },
  { id:12, name:"Mlabbes Douceurs",     desc:"Amandes enrobées de sucre coloré, la friandise tunisienne par excellence.",         price:5,  img:"http://masmoudi.tn/cdn/shop/articles/Le-Mlabes_1024x1024.jpg?v=1676966765",                                                         category:"desserts", badge:null,          rating:4.4, reviews:31  },
];
// STATE
let cart          = [];
let authTab       = "login";
let pwdVisible    = false;
let rememberChecked = false;
let currentUser   = null;
 
// NAVBAR SCROLL
window.addEventListener("scroll", () => {
  document.getElementById("navbar").classList.toggle("scrolled", window.scrollY > 50);
});
// COUNTER ANIMATION
function animateCounter(el, target) {
  let n = 0;
  const step = Math.ceil(target / 80);
  const t = setInterval(() => {
    n += step;
    if (n >= target) { n = target; clearInterval(t); }
    el.textContent = n.toLocaleString("fr");
  }, 20);
}
 
// INTERSECTION OBSERVER
const observer = new IntersectionObserver(entries => {
  entries.forEach((entry, i) => {
    if (!entry.isIntersecting) return;
    setTimeout(() => entry.target.classList.add("visible"), i * 100);
    entry.target.querySelectorAll("[data-target]").forEach(el =>
      animateCounter(el, parseInt(el.dataset.target))
    );
    observer.unobserve(entry.target);
  });
}, { threshold: 0.15 });
function renderMenu(filter) {
  const grid  = document.getElementById("menuGrid");
  const items = filter === "all" ? menuData : menuData.filter(i => i.category === filter);
 
  grid.innerHTML = items.map((item, idx) => `
    <div class="food-card" style="transition-delay:${idx * 0.07}s">
      <div class="food-img" style="background:#f0ebe3;padding:0;overflow:hidden;">
        <img
          src="${item.img}"
          alt="${item.name}"
          onerror="this.src='https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600&auto=format&fit=crop&q=80'"
          style="width:100%;height:100%;object-fit:cover;display:block;transition:transform 0.6s ease;"
          class="food-real-img"
        />
        ${item.badge ? `<span class="food-badge">${item.badge}</span>` : ""}
      </div>
      <div class="food-body">
        <div class="food-rating">
          <span class="stars">${"★".repeat(Math.floor(item.rating))}${"☆".repeat(5 - Math.floor(item.rating))}</span>
          <span>${item.rating} (${item.reviews} avis)</span>
        </div>
        <div class="food-name">${item.name}</div>
        <div class="food-desc">${item.desc}</div>
        <div class="food-footer">
          <div class="food-price">${item.price} DT <span>/ portion</span></div>
          <button class="add-btn" onclick="addToCart(${item.id})">+</button>
        </div>
      </div>
    </div>
  `).join("");
 
  grid.querySelectorAll(".food-card").forEach(el => observer.observe(el));
}
 
function filterMenu(cat, btn) {
  document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active"));
  btn.classList.add("active");
  renderMenu(cat);
}