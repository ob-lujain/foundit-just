var STORAGE_NAME = "just_lost_found_";

var defaultData = [
  {
    id: 1,
    type: "Lost",
    name: "Brown Leather Backpack",
    category: "Bags",
    color: "Brown",
    location: "JUST Main Library",
    date: "2026-11-12",
    desc: "Brown leather backpack with IoT lab notes inside.",
    image: "images/backpack.png",
    status: "Active",
    isMine: true
  },
  {
    id: 2,
    type: "Lost",
    name: "JUST Student ID Card",
    category: "Keys & IDs",
    color: "Silver",
    location: "Engineering Halls (M)",
    date: "2026-11-12",
    desc: "Student ID holder with two small keys.",
    image: "images/ID.jpg",
    status: "Active",
    isMine: true
  },
  {
    id: 3,
    type: "Found",
    name: "Silver MacBook Pro",
    category: "Electronics",
    color: "Silver",
    location: "IT Faculty (A-Building)",
    date: "2026-11-13",
    desc: "Found on a desk near the ground floor labs.",
    image: "https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=85",
    status: "Active",
    isMine: false
  },
  {
    id: 4,
    type: "Found",
    name: "Classic Leather Bag",
    category: "Bags",
    color: "Brown",
    location: "Medical Halls (N)",
    date: "2026-11-13",
    desc: "Found near the Medical Halls cafeteria.",
    image: "images/bag.png",
    status: "Active",
    isMine: false
  }
];

function getData() {
  var saved = localStorage.getItem(STORAGE_NAME);
  if (saved == null) {
    localStorage.setItem(STORAGE_NAME, JSON.stringify(defaultData));
    return defaultData;
  }
  return JSON.parse(saved);
}

function saveData(arr) {
  localStorage.setItem(STORAGE_NAME, JSON.stringify(arr));
}