// Keep Typemill's own inputs and Markdown serialiser. Enhance only our rows.
(() => {
  const names = {
    plandalfbuy: "Buy button · Open a Checkout",
    plandalfcheckout: "Checkout · Show a Checkout on the page",
    plandalftimer: "Deadline timer · Show a countdown using your shop host",
  };
  const labels = {
    link: "Checkout link",
    timer: "Timer slug",
    label: "Button text",
    frame: "Opens as",
    size: "Checkout size",
    align: "Alignment",
    css: "CSS class",
    mode: "Mode",
  };
  const choices = {
    frame: {
      modal: "Centred box",
      slideout: "Panel from the side",
      bottom: "Sheet from the bottom",
      fullscreen: "Full screen",
    },
    timerFrame: {
      inline: "In the page",
      bar: "Floating bar",
      banner: "Strip at the top of the page",
    },
    size: {
      standard: "Standard",
      compact: "Compact",
      wide: "Wide",
      fullscreen: "Full screen",
    },
    align: { left: "Left", center: "Centre", right: "Right" },
    mode: { "": "Site default", live: "Live", test: "Test" },
  };
  function refresh() {
    for (const host of document.querySelectorAll('input[name="shophost"]')) {
      host.style.textTransform = "none";
      host.style.width = "100%";
      host.style.fontSize = "16px";
      host.style.color = "#1c1917";
    }
    for (const picker of document.querySelectorAll(
      'select[title="shortcodename"]',
    )) {
      for (const option of picker.options) {
        const title = Object.hasOwn(names, option.value) && names[option.value];
        if (title && option.textContent !== title) option.textContent = title;
      }
      const group = picker.parentElement.parentElement;
      let note = group.querySelector("[data-pd-note]");
      if (Object.hasOwn(names, picker.value)) {
        if (!note) {
          note = document.createElement("p");
          note.dataset.pdNote = "true";
          group.append(note);
        }
        const message =
          picker.value === "plandalftimer"
            ? "Deadline timers need your shop's own Plandalf host."
            : "Mode: add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account; without both the checkout is live even when you choose Test.";
        if (note.textContent !== message) note.textContent = message;
      } else note?.remove();
      const timer = picker.value === "plandalftimer";
      for (const row of picker.parentElement.parentElement.querySelectorAll(
        'label[for="key"]',
      )) {
        const input = row.parentElement.querySelector("input");
        if (!input) continue;
        const raw = row.textContent.trim();
        const key = Object.hasOwn(labels, raw) ? raw : row.dataset.pdKey;
        if (row.dataset.pdKey && key !== row.dataset.pdKey) {
          input.hidden = false;
          row.parentElement.querySelector("[data-pd]")?.remove();
          input.removeAttribute("placeholder");
        }
        if (
          !Object.hasOwn(names, picker.value) ||
          !Object.hasOwn(labels, key)
        ) {
          if (row.dataset.pdKey) {
            delete row.dataset.pdKey;
            input.hidden = false;
            row.parentElement.querySelector("[data-pd]")?.remove();
          }
          continue;
        }
        row.dataset.pdKey = key;
        const title = timer && key === "frame" ? "Shows as" : labels[key];
        if (row.textContent !== title) row.textContent = title;
        input.setAttribute("aria-label", title);
        if (key === "link")
          input.placeholder = "Paste a Checkout link or enter a slug";
        const values = choices[timer && key === "frame" ? "timerFrame" : key];
        if (!values) continue;
        let select = row.parentElement.querySelector("[data-pd]");
        if (select?.dataset.pd !== title) {
          select?.remove();
          select = document.createElement("select");
          select.dataset.pd = title;
          select.className = input.className;
          select.setAttribute("aria-label", title);
          for (const [value, text] of Object.entries(values))
            select.add(new Option(text, value));
          select.onchange = () => {
            input.value = select.value;
            input.dispatchEvent(new Event("input", { bubbles: true }));
          };
          input.hidden = true;
          input.after(select);
        }
        select.value = input.value || Object.keys(values)[0];
      }
    }
  }
  new MutationObserver(refresh).observe(document.body, {
    subtree: true,
    childList: true,
  });
  document.addEventListener("change", () => queueMicrotask(refresh));
  refresh();
})();
