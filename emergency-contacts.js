(function () {
        const field = document.getElementById('emergencySearch');
        const cards = Array.from(document.querySelectorAll('#emergencyContactGrid .contact-card'));
        const empty = document.getElementById('emergencySearchEmpty');
        if (!field || !empty) return;
        field.addEventListener('input', function () {
          const term = field.value.toLocaleLowerCase().trim();
          let count = 0;
          cards.forEach(function (card) {
            const match = !term || (card.dataset.contactSearch || '').includes(term);
            card.hidden = !match;
            if (match) count++;
          });
          empty.hidden = !term || count > 0;
        });
      })();
