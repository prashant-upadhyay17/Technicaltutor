/**
 * TechnicalTutor Hero Terminal Simulator
 * Interactive developer console showcasing HTML, CSS, JS, PHP, and MySQL syntax with live output simulation.
 */

document.addEventListener('DOMContentLoaded', () => {
    initHeroTerminal();
});

function initHeroTerminal() {
    const terminalEl = document.querySelector('#hero-learning-terminal');
    if (!terminalEl) return;

    const tabButtons = terminalEl.querySelectorAll('.terminal-tab-btn');
    const codeBody = terminalEl.querySelector('#terminal-code-content');
    const runBtn = terminalEl.querySelector('#terminal-run-code-btn');
    const statusBadge = terminalEl.querySelector('#terminal-status-text');

    const snippets = {
        html: {
            filename: 'index.html',
            status: 'HTML5 Living Standard',
            code: [
                { num: 1, html: '<span class="syn-tag">&lt;main</span> <span class="syn-attr">id</span>=<span class="syn-str">"app"</span><span class="syn-tag">&gt;</span>' },
                { num: 2, html: '  <span class="syn-tag">&lt;article</span> <span class="syn-attr">class</span>=<span class="syn-str">"card"</span><span class="syn-tag">&gt;</span>' },
                { num: 3, html: '    <span class="syn-tag">&lt;h1&gt;</span>TechnicalTutor Digital Learning<span class="syn-tag">&lt;/h1&gt;</span>' },
                { num: 4, html: '    <span class="syn-tag">&lt;p&gt;</span>Build skills by writing real code.<span class="syn-tag">&lt;/p&gt;</span>' },
                { num: 5, html: '  <span class="syn-tag">&lt;/article&gt;</span>' },
                { num: 6, html: '<span class="syn-tag">&lt;/main&gt;</span>' }
            ],
            output: 'DOM Rendered: &lt;main&gt; root mounted with accessible landmarks.'
        },
        css: {
            filename: 'styles.css',
            status: 'CSS Modern Grid & Aurora',
            code: [
                { num: 1, html: '<span class="syn-kw">.card-grid</span> {' },
                { num: 2, html: '  <span class="syn-prop">display</span>: <span class="syn-val">grid</span>;' },
                { num: 3, html: '  <span class="syn-prop">grid-template-columns</span>: <span class="syn-fn">repeat</span>(<span class="syn-val">auto-fit</span>, <span class="syn-fn">minmax</span>(<span class="syn-val">280px</span>, <span class="syn-val">1fr</span>));' },
                { num: 4, html: '  <span class="syn-prop">gap</span>: <span class="syn-val">1.5rem</span>;' },
                { num: 5, html: '  <span class="syn-prop">backdrop-filter</span>: <span class="syn-fn">blur</span>(<span class="syn-val">16px</span>);' },
                { num: 6, html: '}' }
            ],
            output: 'CSS Computed: Responsive layout active across all breakpoints.'
        },
        javascript: {
            filename: 'app.js',
            status: 'ES2026 Asynchronous Stream',
            code: [
                { num: 1, html: '<span class="syn-kw">async function</span> <span class="syn-fn">fetchTutorials</span>(<span class="syn-attr">topic</span>) {' },
                { num: 2, html: '  <span class="syn-kw">const</span> <span class="syn-prop">res</span> = <span class="syn-kw">await</span> <span class="syn-fn">fetch</span>(<span class="syn-str">`/api/tutorials?category=${topic}`</span>);' },
                { num: 3, html: '  <span class="syn-kw">const</span> <span class="syn-prop">data</span> = <span class="syn-kw">await</span> <span class="syn-prop">res</span>.<span class="syn-fn">json</span>();' },
                { num: 4, html: '  <span class="syn-fn">console</span>.<span class="syn-fn">log</span>(<span class="syn-str">"Tutorials Loaded:"</span>, <span class="syn-prop">data</span>.<span class="syn-prop">length</span>);' },
                { num: 5, html: '  <span class="syn-kw">return</span> <span class="syn-prop">data</span>;' },
                { num: 6, html: '}' }
            ],
            output: 'Console: [OK] Promise resolved with 12 tutorials in 42ms.'
        },
        php: {
            filename: 'Database.php',
            status: 'PHP 8.2+ Strict Typing & PDO',
            code: [
                { num: 1, html: '<span class="syn-kw">&lt;?php</span> <span class="syn-kw">declare</span>(strict_types=1);' },
                { num: 2, html: '<span class="syn-kw">class</span> <span class="syn-fn">DatabaseConnection</span> {' },
                { num: 3, html: '  <span class="syn-kw">public function</span> <span class="syn-fn">query</span>(<span class="syn-kw">string</span> <span class="syn-attr">$sql</span>, <span class="syn-kw">array</span> <span class="syn-attr">$params</span> = []): <span class="syn-kw">array</span> {' },
                { num: 4, html: '    <span class="syn-attr">$stmt</span> = <span class="syn-attr">$this</span>-&gt;<span class="syn-prop">pdo</span>-&gt;<span class="syn-fn">prepare</span>(<span class="syn-attr">$sql</span>);' },
                { num: 5, html: '    <span class="syn-attr">$stmt</span>-&gt;<span class="syn-fn">execute</span>(<span class="syn-attr">$params</span>);' },
                { num: 6, html: '    <span class="syn-kw">return</span> <span class="syn-attr">$stmt</span>-&gt;<span class="syn-fn">fetchAll</span>();' },
                { num: 7, html: '  }' },
                { num: 8, html: '}' }
            ],
            output: 'PHP Server: PDO transaction verified with 0 injection vectors.'
        },
        mysql: {
            filename: 'queries.sql',
            status: 'MySQL 8 Relational Engine',
            code: [
                { num: 1, html: '<span class="syn-kw">SELECT</span> <span class="syn-prop">c</span>.<span class="syn-prop">name</span>, <span class="syn-fn">COUNT</span>(<span class="syn-prop">t</span>.<span class="syn-prop">id</span>) <span class="syn-kw">AS</span> <span class="syn-prop">total_tutorials</span>' },
                { num: 2, html: '<span class="syn-kw">FROM</span> <span class="syn-prop">categories</span> <span class="syn-prop">c</span>' },
                { num: 3, html: '<span class="syn-kw">LEFT JOIN</span> <span class="syn-prop">tutorials</span> <span class="syn-prop">t</span> <span class="syn-kw">ON</span> <span class="syn-prop">c</span>.<span class="syn-prop">id</span> = <span class="syn-prop">t</span>.<span class="syn-prop">category_id</span>' },
                { num: 4, html: '<span class="syn-kw">WHERE</span> <span class="syn-prop">t</span>.<span class="syn-prop">is_published</span> = 1' },
                { num: 5, html: '<span class="syn-kw">GROUP BY</span> <span class="syn-prop">c</span>.<span class="syn-prop">id</span>, <span class="syn-prop">c</span>.<span class="syn-prop">name</span>;' }
            ],
            output: 'Query Executed: 8 category rows grouped in 0.0008 sec.'
        }
    };

    let activeLang = 'javascript';

    function renderSnippet(lang) {
        const item = snippets[lang];
        if (!item) return;

        let linesHtml = '';
        item.code.forEach(line => {
            linesHtml += `
                <div class="code-line">
                    <span class="line-num">${line.num}</span>
                    <span class="code-text">${line.html}</span>
                </div>
            `;
        });

        codeBody.innerHTML = linesHtml;
        if (statusBadge) statusBadge.textContent = item.status;
    }

    // Tab buttons event listeners
    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            tabButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeLang = btn.dataset.lang;
            renderSnippet(activeLang);
        });
    });

    // Run Code simulation button
    if (runBtn) {
        runBtn.addEventListener('click', () => {
            const item = snippets[activeLang];
            runBtn.textContent = 'Running...';
            runBtn.disabled = true;

            setTimeout(() => {
                runBtn.textContent = 'Run Snippet';
                runBtn.disabled = false;
                if (window.showToast) {
                    showToast(item.output, 'success');
                }
            }, 400);
        });
    }

    // Initialize with default
    renderSnippet(activeLang);
}
