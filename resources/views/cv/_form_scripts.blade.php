@push('scripts')
    <script>
        (function() {
            const form = document.getElementById('cv-form');
            if (!form) return;

            function rebuildExperience() {
                document.querySelectorAll('[data-experience-row]').forEach((row, i) => {
                    row.querySelectorAll('[data-exp-field]').forEach((el) => {
                        el.name = 'experience[' + i + '][' + el.dataset.expField + ']';
                    });
                    row.querySelectorAll('[data-exp-links] [data-link-row]').forEach((lr, j) => {
                        lr.querySelectorAll('[data-link-field]').forEach((el) => {
                            el.name = 'experience[' + i + '][links][' + j + '][' + el.dataset.linkField + ']';
                        });
                    });
                });
            }

            function rebuildEducation() {
                document.querySelectorAll('[data-education-row]').forEach((row, i) => {
                    row.querySelectorAll('[data-edu-field]').forEach((el) => {
                        el.name = 'education[' + i + '][' + el.dataset.eduField + ']';
                    });
                    row.querySelectorAll('[data-edu-links] [data-link-row]').forEach((lr, j) => {
                        lr.querySelectorAll('[data-link-field]').forEach((el) => {
                            el.name = 'education[' + i + '][links][' + j + '][' + el.dataset.linkField + ']';
                        });
                    });
                });
            }

            function rebuildProjects() {
                document.querySelectorAll('[data-project-row]').forEach((row, i) => {
                    row.querySelectorAll('[data-proj-field]').forEach((el) => {
                        el.name = 'projects[' + i + '][' + el.dataset.projField + ']';
                    });
                    row.querySelectorAll('[data-proj-links] [data-link-row]').forEach((lr, j) => {
                        lr.querySelectorAll('[data-link-field]').forEach((el) => {
                            el.name = 'projects[' + i + '][links][' + j + '][' + el.dataset.linkField + ']';
                        });
                    });
                });
            }

            function rebuildOthers() {
                document.querySelectorAll('[data-other-row]').forEach((row, i) => {
                    row.querySelectorAll('[data-other-field]').forEach((el) => {
                        el.name = 'others[' + i + '][' + el.dataset.otherField + ']';
                    });
                    row.querySelectorAll('[data-other-links] [data-link-row]').forEach((lr, j) => {
                        lr.querySelectorAll('[data-link-field]').forEach((el) => {
                            el.name = 'others[' + i + '][links][' + j + '][' + el.dataset.linkField + ']';
                        });
                    });
                });
            }

            form.addEventListener('submit', function() {
                rebuildExperience();
                rebuildEducation();
                rebuildProjects();
                rebuildOthers();
            });

            function cloneTemplate(id) {
                const t = document.getElementById(id);
                if (!t || !t.content) return null;
                return document.importNode(t.content, true);
            }

            document.getElementById('add-experience')?.addEventListener('click', function() {
                const c = document.getElementById('experience-rows');
                const n = c.querySelectorAll('[data-experience-row]').length;
                const frag = cloneTemplate('tpl-experience');
                if (!frag) return;
                const tmp = document.createElement('div');
                tmp.appendChild(frag);
                tmp.innerHTML = tmp.innerHTML.replace(/__I__/g, String(n));
                c.insertAdjacentHTML('beforeend', tmp.innerHTML);
            });

            document.getElementById('add-education')?.addEventListener('click', function() {
                const c = document.getElementById('education-rows');
                const n = c.querySelectorAll('[data-education-row]').length;
                const frag = cloneTemplate('tpl-education');
                if (!frag) return;
                const tmp = document.createElement('div');
                tmp.appendChild(frag);
                tmp.innerHTML = tmp.innerHTML.replace(/__I__/g, String(n));
                c.insertAdjacentHTML('beforeend', tmp.innerHTML);
            });

            document.getElementById('add-project')?.addEventListener('click', function() {
                const c = document.getElementById('project-rows');
                const n = c.querySelectorAll('[data-project-row]').length;
                const frag = cloneTemplate('tpl-project');
                if (!frag) return;
                const tmp = document.createElement('div');
                tmp.appendChild(frag);
                tmp.innerHTML = tmp.innerHTML.replace(/__I__/g, String(n));
                c.insertAdjacentHTML('beforeend', tmp.innerHTML);
            });

            document.getElementById('add-other')?.addEventListener('click', function() {
                const c = document.getElementById('other-rows');
                const n = c.querySelectorAll('[data-other-row]').length;
                const frag = cloneTemplate('tpl-other');
                if (!frag) return;
                const tmp = document.createElement('div');
                tmp.appendChild(frag);
                tmp.innerHTML = tmp.innerHTML.replace(/__I__/g, String(n));
                c.insertAdjacentHTML('beforeend', tmp.innerHTML);
            });

            document.addEventListener('click', function(e) {
                const t = e.target;
                if (t.matches('[data-add-exp-link]')) {
                    const row = t.closest('[data-experience-row]');
                    const wrap = row?.querySelector('[data-exp-links]');
                    const pi = Array.from(document.querySelectorAll('[data-experience-row]')).indexOf(row);
                    const li = wrap.querySelectorAll('[data-link-row]').length;
                    const frag = cloneTemplate('tpl-experience-link');
                    if (!frag || !wrap) return;
                    const tmp = document.createElement('div');
                    tmp.appendChild(frag);
                    wrap.insertAdjacentHTML('beforeend', tmp.innerHTML.replace(/__PI__/g, String(pi)).replace(
                        /__LI__/g, String(li)));
                }
                if (t.matches('[data-add-edu-link]')) {
                    const row = t.closest('[data-education-row]');
                    const wrap = row?.querySelector('[data-edu-links]');
                    const pi = Array.from(document.querySelectorAll('[data-education-row]')).indexOf(row);
                    const li = wrap.querySelectorAll('[data-link-row]').length;
                    const frag = cloneTemplate('tpl-education-link');
                    if (!frag || !wrap) return;
                    const tmp = document.createElement('div');
                    tmp.appendChild(frag);
                    wrap.insertAdjacentHTML('beforeend', tmp.innerHTML.replace(/__PI__/g, String(pi)).replace(
                        /__LI__/g, String(li)));
                }
                if (t.matches('[data-add-proj-link]')) {
                    const row = t.closest('[data-project-row]');
                    const wrap = row?.querySelector('[data-proj-links]');
                    const pi = Array.from(document.querySelectorAll('[data-project-row]')).indexOf(row);
                    const li = wrap.querySelectorAll('[data-link-row]').length;
                    const frag = cloneTemplate('tpl-project-link');
                    if (!frag || !wrap) return;
                    const tmp = document.createElement('div');
                    tmp.appendChild(frag);
                    wrap.insertAdjacentHTML('beforeend', tmp.innerHTML.replace(/__PI__/g, String(pi)).replace(
                        /__LI__/g, String(li)));
                }
                if (t.matches('[data-add-other-link]')) {
                    const row = t.closest('[data-other-row]');
                    const wrap = row?.querySelector('[data-other-links]');
                    const pi = Array.from(document.querySelectorAll('[data-other-row]')).indexOf(row);
                    const li = wrap.querySelectorAll('[data-link-row]').length;
                    const frag = cloneTemplate('tpl-other-link');
                    if (!frag || !wrap) return;
                    const tmp = document.createElement('div');
                    tmp.appendChild(frag);
                    wrap.insertAdjacentHTML('beforeend', tmp.innerHTML.replace(/__PI__/g, String(pi)).replace(
                        /__LI__/g, String(li)));
                }
                if (t.matches('[data-remove-link]')) {
                    t.closest('[data-link-row]')?.remove();
                }
                if (t.matches('[data-remove-exp]')) {
                    t.closest('[data-experience-row]')?.remove();
                }
                if (t.matches('[data-remove-edu]')) {
                    t.closest('[data-education-row]')?.remove();
                }
                if (t.matches('[data-remove-proj]')) {
                    t.closest('[data-project-row]')?.remove();
                }
                if (t.matches('[data-remove-other]')) {
                    t.closest('[data-other-row]')?.remove();
                }
                if (t.matches('[data-remove-skill]')) {
                    const sr = t.closest('[data-skill-row]');
                    const box = document.getElementById('skill-rows');
                    if (box && box.querySelectorAll('[data-skill-row]').length > 1) sr?.remove();
                }
            });

            document.getElementById('add-skill')?.addEventListener('click', function() {
                const box = document.getElementById('skill-rows');
                if (!box) return;
                const div = document.createElement('div');
                div.className = 'flex gap-2';
                div.setAttribute('data-skill-row', '');
                div.innerHTML =
                    '<input type="text" name="skills[]" value="" class="flex-1 rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-white focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600">' +
                    '<button type="button" data-remove-skill class="rounded-lg border border-zinc-600 px-2 text-zinc-400 hover:bg-zinc-800">✕</button>';
                box.appendChild(div);
            });
        })();
    </script>
@endpush
