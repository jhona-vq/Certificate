// Highlight active sidebar link based on current page
(function(){
  const path = location.pathname.split("/").pop() || "dashboard.html";
  document.querySelectorAll(".nav a").forEach(a=>{
    const href = a.getAttribute("href");
    if(href && href.includes(path)) a.classList.add("active");
  });
})();

// Chart.js donut helper
function renderDonutChart(canvasId, labels, values){
  const el = document.getElementById(canvasId);
  if(!el || typeof Chart === "undefined") return;

  // destroy existing chart if any (avoid duplicates)
  if(el._chart) el._chart.destroy();

  el._chart = new Chart(el, {
    type: "doughnut",
    data: {
      labels,
      datasets: [{
        data: values,
        borderWidth: 0,
        hoverOffset: 6
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: "68%",
      plugins: {
        legend: {
          position: "left",
          labels: {
            boxWidth: 10,
            boxHeight: 10,
            usePointStyle: true,
            pointStyle: "circle",
            font: { size: 12, weight: "700" }
          }
        },
        tooltip: {
          callbacks: {
            label: (ctx) => `${ctx.label}: ${ctx.parsed}`
          }
        }
      }
    }
  });
}
let donutChart, barChart, lineChart;

// --- helper: create donut ---
function initDonut(canvasId, labels, values){
  const el = document.getElementById(canvasId);
  if(!el || typeof Chart === "undefined") return;

  donutChart = new Chart(el, {
    type: "doughnut",
    data: {
      labels,
      datasets: [{ data: values, borderWidth: 0, hoverOffset: 6 }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: "68%",
      plugins: {
        legend: {
          position: "left",
          labels: {
            boxWidth: 10,
            boxHeight: 10,
            usePointStyle: true,
            pointStyle: "circle",
            font: { size: 12, weight: "700" }
          }
        }
      }
    }
  });
}

// --- helper: create bar ---
function initBar(canvasId, labels, values){
  const el = document.getElementById(canvasId);
  if(!el || typeof Chart === "undefined") return;

  barChart = new Chart(el, {
    type: "bar",
    data: {
      labels,
      datasets: [{
        label: "Requests",
        data: values,
        borderWidth: 0,
        borderRadius: 10
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        x: { grid: { display: false } },
        y: { beginAtZero: true }
      }
    }
  });
}

// --- helper: create line ---
function initLine(canvasId, labels, values){
  const el = document.getElementById(canvasId);
  if(!el || typeof Chart === "undefined") return;

  lineChart = new Chart(el, {
    type: "line",
    data: {
      labels,
      datasets: [{
        label: "Issued",
        data: values,
        tension: 0.35,
        fill: true,
        pointRadius: 3
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        x: { grid: { display: false } },
        y: { beginAtZero: true }
      }
    }
  });
}

// --- update charts data (realtime) ---
function updateCharts(payload){
  // payload format:
  // {
  //  donut: { labels:[], values:[] },
  //  bar: { labels:[], values:[] },
  //  line:{ labels:[], values:[] },
  //  cards:{ pending, issuedToday, totalResidents, totalCerts }
  // }

  if (payload.cards){
    const setText = (id, val) => {
      const el = document.getElementById(id);
      if(el) el.textContent = String(val ?? 0);
    };
    setText("pendingCount", payload.cards.pending);
    setText("issuedToday", payload.cards.issuedToday);
    setText("totalResidents", payload.cards.totalResidents);
    setText("totalCerts", payload.cards.totalCerts);
  }

  if(donutChart && payload.donut){
    donutChart.data.labels = payload.donut.labels;
    donutChart.data.datasets[0].data = payload.donut.values;
    donutChart.update();
  }

  if(barChart && payload.bar){
    barChart.data.labels = payload.bar.labels;
    barChart.data.datasets[0].data = payload.bar.values;
    barChart.update();
  }

  if(lineChart && payload.line){
    lineChart.data.labels = payload.line.labels;
    lineChart.data.datasets[0].data = payload.line.values;
    lineChart.update();
  }
}

// OPTION 1: simulated realtime (random) ✅
function startRealtimeMock(intervalMs = 2000){
  setInterval(() => {
    const labels = ["Mon","Tue","Wed","Thu","Fri","Sat","Sun"];
    const randArr = () => labels.map(()=> Math.floor(Math.random()*8));

    const donutLabels = ["Barangay Clearance","Indigency","Residency"];
    const donutValues = donutLabels.map(()=> Math.floor(Math.random()*5));

    updateCharts({
      donut: { labels: donutLabels, values: donutValues },
      bar: { labels, values: randArr() },
      line: { labels, values: randArr() },
      cards: {
        pending: Math.floor(Math.random()*5),
        issuedToday: Math.floor(Math.random()*5),
        totalResidents: 6 + Math.floor(Math.random()*3),
        totalCerts: 1 + Math.floor(Math.random()*4)
      }
    });
  }, intervalMs);
}

// OPTION 2: real realtime from server via fetch ✅ (polling)
async function fetchRealtimeFromServer(url){
  const res = await fetch(url, { cache: "no-store" });
  if(!res.ok) throw new Error("Failed to fetch realtime data");
  return await res.json();
}

function startRealtimePolling(url, intervalMs = 2000){
  const tick = async () => {
    try{
      const data = await fetchRealtimeFromServer(url);
      updateCharts(data);
    }catch(e){
      // silent fail to avoid annoying alerts
      console.warn(e);
    }
  };
  tick();
  setInterval(tick, intervalMs);
}
// ===== MODAL CORE =====
function openModal({ title, sub, bodyHTML, footerHTML }) {
  const modal = document.getElementById("appModal");
  if(!modal) return;

  document.getElementById("modalTitle").textContent = title || "Details";
  document.getElementById("modalSub").textContent = sub || "";
  document.getElementById("modalBody").innerHTML = bodyHTML || "";
  document.getElementById("modalFooter").innerHTML = footerHTML || "";

  modal.classList.add("show");
  modal.setAttribute("aria-hidden", "false");
}

function closeModal(){
  const modal = document.getElementById("appModal");
  if(!modal) return;
  modal.classList.remove("show");
  modal.setAttribute("aria-hidden", "true");
}

document.addEventListener("click", (e) => {
  if(e.target.closest("[data-close='1']")) closeModal();
});

// ESC close
document.addEventListener("keydown", (e) => {
  if(e.key === "Escape") closeModal();
});

// ===== Requests modal binding (works for Requests + Reports) =====
function bindModalActions(){
  // For buttons/links with data-modal="request" or data-modal="report"
  document.querySelectorAll("[data-modal]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const type = btn.getAttribute("data-modal");
      const payload = btn.getAttribute("data-payload"); // JSON string

      let data = {};
      try { data = payload ? JSON.parse(payload) : {}; } catch(e){}

      if(type === "request"){
        openModal({
          title: "Request Details",
          sub: data.request_id ? `Request ID: ${data.request_id}` : "—",
          bodyHTML: `
            <div class="kv">
              <div class="k">Resident</div><div class="v">${data.resident || "—"}</div>
              <div class="k">Certificate</div><div class="v">${data.certificate || "—"}</div>
              <div class="k">Purpose</div><div class="v">${data.purpose || "—"}</div>
              <div class="k">Date</div><div class="v">${data.date || "—"}</div>
              <div class="k">Status</div><div class="v">${data.status || "—"}</div>
            </div>
          `,
          footerHTML: `
            <button class="btn" type="button" data-close="1">Close</button>
            <button class="btn danger" type="button" id="btnReject">Reject</button>
            <button class="btn primary" type="button" id="btnApprove">Approve</button>
          `
        });

        // demo actions
        setTimeout(() => {
          const approve = document.getElementById("btnApprove");
          const reject  = document.getElementById("btnReject");

          if(approve){
            approve.onclick = () => {
              alert("Approved (demo). Next step: connect to PHP endpoint / database.");
              closeModal();
            };
          }
          if(reject){
            reject.onclick = () => {
              alert("Rejected (demo). Next step: connect to PHP endpoint / database.");
              closeModal();
            };
          }
        }, 0);
      }

      if(type === "report"){
        openModal({
          title: "Report Details",
          sub: data.date ? `Issued: ${data.date}` : "—",
          bodyHTML: `
            <div class="kv">
              <div class="k">Resident</div><div class="v">${data.resident || "—"}</div>
              <div class="k">Certificate</div><div class="v">${data.certificate || "—"}</div>
              <div class="k">Purpose</div><div class="v">${data.purpose || "—"}</div>
              <div class="k">Issued By</div><div class="v">${data.issued_by || "—"}</div>
            </div>
          `,
          footerHTML: `
            <button class="btn" type="button" data-close="1">Close</button>
            <button class="btn primary" type="button" id="btnPrint">Print</button>
          `
        });

        setTimeout(() => {
          const printBtn = document.getElementById("btnPrint");
          if(printBtn){
            printBtn.onclick = () => {
              alert("Print (demo). Next step: open printable page or window.print()");
            };
          }
        }, 0);
      }
    });
  });
}

// call after page load
document.addEventListener("DOMContentLoaded", bindModalActions);

// ===== Residents modals (Edit/Delete) =====
document.addEventListener("click", (e) => {
  const btn = e.target.closest("[data-modal]");
  if(!btn) return;

  const type = btn.getAttribute("data-modal");
  const payload = btn.getAttribute("data-payload");

  let data = {};
  try { data = payload ? JSON.parse(payload) : {}; } catch(e){}

  // find the row (para ma-update/delete natin)
  const tr = btn.closest("tr");

  if(type === "resident-edit"){
    openModal({
      title: "Edit Resident",
      sub: data.id ? `Resident ID: ${data.id}` : "—",
      bodyHTML: `
        <div class="kv">
          <div class="k">Name</div>
          <div class="v"><input id="r_name" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:10px;" value="${escapeHtml(data.name || "")}"></div>

          <div class="k">Age</div>
          <div class="v"><input id="r_age" type="number" min="0" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:10px;" value="${escapeHtml(data.age || "")}"></div>

          <div class="k">Address</div>
          <div class="v"><input id="r_address" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:10px;" value="${escapeHtml(data.address || "")}"></div>

          <div class="k">Contact</div>
          <div class="v"><input id="r_contact" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:10px;" value="${escapeHtml(data.contact || "")}"></div>

          <div class="k">Status</div>
          <div class="v">
            <select id="r_status" style="width:100%;padding:10px;border:1px solid var(--border);border-radius:10px;">
              <option value="Active" ${data.status==="Active" ? "selected":""}>Active</option>
              <option value="Inactive" ${data.status==="Inactive" ? "selected":""}>Inactive</option>
            </select>
          </div>
        </div>
      `,
      footerHTML: `
        <button class="btn" type="button" data-close="1">Cancel</button>
        <button class="btn primary" type="button" id="btnResidentSave">Save</button>
      `
    });

    // save -> update row cells (front-end only)
    setTimeout(() => {
      const saveBtn = document.getElementById("btnResidentSave");
      if(!saveBtn) return;

      saveBtn.onclick = () => {
        if(!tr) return;

        const name = document.getElementById("r_name").value.trim();
        const age = document.getElementById("r_age").value.trim();
        const address = document.getElementById("r_address").value.trim();
        const contact = document.getElementById("r_contact").value.trim();
        const status = document.getElementById("r_status").value;

        // update table columns (Name, Age, Address, Contact, Status)
        tr.children[0].textContent = name || "—";
        tr.children[1].textContent = age || "—";
        tr.children[2].textContent = address || "—";
        tr.children[3].textContent = contact || "—";

        // status badge
        tr.children[4].innerHTML =
          status === "Active"
            ? `<span class="badge-pill badge-green">Active</span>`
            : `<span class="badge-pill badge-gray">Inactive</span>`;

        // IMPORTANT: update the buttons payload too (so next edit shows updated values)
        const editBtn = tr.querySelector("[data-modal='resident-edit']");
        if(editBtn){
          const newPayload = {
            id: data.id || "",
            name, age, address, contact,
            status
          };
          editBtn.setAttribute("data-payload", JSON.stringify(newPayload).replaceAll('"', '&quot;'));
        }

        closeModal();
      };
    }, 0);
  }

  if(type === "resident-delete"){
    openModal({
      title: "Delete Resident",
      sub: data.id ? `Resident ID: ${data.id}` : "—",
      bodyHTML: `
        <div style="font-size:13px; font-weight:800;">
          Are you sure you want to delete <span style="color:#b91c1c;">${escapeHtml(data.name || "this resident")}</span>?
        </div>
        <div style="margin-top:6px; font-size:12px; color:var(--muted); font-weight:700;">
          This action cannot be undone.
        </div>
      `,
      footerHTML: `
        <button class="btn" type="button" data-close="1">Cancel</button>
        <button class="btn danger" type="button" id="btnResidentDelete">Delete</button>
      `
    });

    setTimeout(() => {
      const delBtn = document.getElementById("btnResidentDelete");
      if(!delBtn) return;

      delBtn.onclick = () => {
        if(tr) tr.remove();
        closeModal();
      };
    }, 0);
  }
});

// helper escape to avoid breaking HTML
function escapeHtml(str){
  return String(str ?? "")
    .replaceAll("&","&amp;")
    .replaceAll("<","&lt;")
    .replaceAll(">","&gt;")
    .replaceAll('"',"&quot;")
    .replaceAll("'","&#039;");
}