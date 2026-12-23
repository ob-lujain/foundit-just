var STORAGE_NAME = "just_lost_found_v2";

var JUST_LOCATIONS = [
  {
    group: "Medical Campus",
    items: [
      "Medicine Square (M)",
      "Nursing Square (N)",
      "Dentistry Square (D)",
      "Pharmacy Square (P)",
      "Science & Arts Square (PH)",
      "Lecture Halls Complex (Mall)",
      "Dental Clinics",
      "King Abdullah Univ. Hospital (KAUH)"
    ]
  },
  {
    group: "Engineering Campus",
    items: [
      "Architecture & Vet (A / G)",
      "Civil & Agriculture (C)",
      "Mechanical & Industrial (M)",
      "Electrical & IT (E / N)",
      "Chemical & Biomedical (CH)",
      "Engineering Workshops (341 / 342 / 344)"
    ]
  },
  {
    group: "Central & Facilities",
    items: [
      "JUST Main Library",
      "Presidency & Finance",
      "Bus Complex & Parking",
      "Sports Complex & Fields",
      "The Lake",
      "University Mosque "
    ]
  }
];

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
    location: "Mechanical & Industrial (M)",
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
    location: "Electrical & IT (E / N)",
    date: "2026-11-13",
    desc: "Found on a desk near the ground floor labs.",
    image: "https://images/laptop.png",
    status: "Active",
    isMine: false
  },
  {
    id: 4,
    type: "Found",
    name: "Classic Leather Bag",
    category: "Bags",
    color: "Brown",
    location: "Nursing Square (N)",
    date: "2026-11-13",
    desc: "Found near the Medical Halls cafeteria.",
    image: "images/bag.png",
    status: "Active",
    isMine: false
  }
];

function fillLocationSelect(selectId, firstOptionText, firstOptionValue) {
  var select = document.getElementById(selectId);
  if (!select) return;

  var html = '<option value="' + firstOptionValue + '">' + firstOptionText + '</option>';

  for (var i = 0; i < JUST_LOCATIONS.length; i++) {
    var section = JUST_LOCATIONS[i];
    html += '<optgroup label="' + section.group + '">';
    for (var j = 0; j < section.items.length; j++) {
      var loc = section.items[j];
      html += '<option value="' + loc + '">' + loc + '</option>';
    }
    html += '</optgroup>';
  }

  select.innerHTML = html;
}

function escapeHtml(value) {
  return String(value ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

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

// ===== Smart Matches Engine (FoundIt - JUST) =====
function normalizeText(str) {
  return (str || "")
    .toLowerCase()
    .replace(/[^\p{L}\p{N}\s]/gu, " ")
    .split(/\s+/)
    .filter(function (w) {
      return w.length > 2 && ["the", "and", "with", "for", "from", "found", "lost", "في", "من", "على"].indexOf(w) === -1;
    });
}

function daysDiff(dateA, dateB) {
  var a = new Date(dateA);
  var b = new Date(dateB);
  if (isNaN(a.getTime()) || isNaN(b.getTime())) return 999;
  return Math.abs(Math.round((a - b) / (1000 * 60 * 60 * 24)));
}

function scoreMatch(itemA, itemB) {
  if (!itemA || !itemB || itemA.id === itemB.id) return null;
  if (itemA.type === itemB.type) return null; // Lost <-> Found only
  if (itemA.status === "Resolved" || itemB.status === "Resolved") return null;

  var score = 0;
  var reasons = [];

  // 1. Category (30 pts)
  if (itemA.category && itemB.category && itemA.category === itemB.category) {
    score += 30;
    reasons.push("Same category");
  }

  // 2. Campus Location / Building (25 pts)
  if (itemA.location && itemB.location && itemA.location === itemB.location) {
    score += 25;
    reasons.push("Same building");
  }

  // 3. Keyword overlap in name + desc (30 pts)
  var wordsA = normalizeText((itemA.name || "") + " " + (itemA.desc || ""));
  var wordsB = new Set(normalizeText((itemB.name || "") + " " + (itemB.desc || "")));
  var overlap = 0;
  wordsA.forEach(function (w) {
    if (wordsB.has(w)) overlap++;
  });
  if (overlap > 0) {
    var kwScore = Math.min(30, overlap * 10);
    score += kwScore;
    reasons.push(overlap + " keyword match" + (overlap > 1 ? "es" : ""));
  }

  // 4. Date proximity (15 pts)
  var diff = daysDiff(itemA.date, itemB.date);
  if (diff <= 1) {
    score += 15;
    reasons.push("Same/next day");
  } else if (diff <= 3) {
    score += 10;
    reasons.push("Within 3 days");
  } else if (diff <= 7) {
    score += 5;
    reasons.push("Within a week");
  }

  return {
    score: Math.min(100, score),
    reasons: reasons,
    source: itemA,
    candidate: itemB
  };
}

function getSmartMatches(allItems, selectedId, minScore) {
  var threshold = typeof minScore === "number" ? minScore : 40;
  var results = [];
  var seenPairs = new Set();

  var sources = selectedId
    ? allItems.filter(function (x) { return String(x.id) === String(selectedId); })
    : allItems;

  sources.forEach(function (src) {
    allItems.forEach(function (cand) {
      var match = scoreMatch(src, cand);
      if (!match || match.score < threshold) return;

      var pairKey = [String(src.id), String(cand.id)].sort().join("::");
      if (seenPairs.has(pairKey)) return;
      seenPairs.add(pairKey);

      results.push(match);
    });
  });

  results.sort(function (a, b) { return b.score - a.score; });
  return results;
}