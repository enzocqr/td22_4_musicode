<section class="flex flex-col gap-4" id="header">
    <h2 class="border-b border-slate-200 pb-2 text-xl font-semibold">En-tête</h2>

    <p class="font-mono text-xs text-slate-500">Visiteur</p>
    <div class="overflow-hidden rounded-lg border border-dashed border-slate-300">
        <header class="bg-linear-to-r from-sky-300 to-indigo-400 py-4 drop-shadow-sm">
            <div class="mx-auto flex max-w-[1152px] flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4">
                <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="#">
                    <img class="block size-10" src="components_files/logo_fQxK.svg" width="40" height="40" alt="">
                    <span>Musicode</span>
                </a>
                <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                    <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="#" aria-current="page">Catalogue</a>
                    <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="#">Connexion</a>
                    <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="#">Inscription</a>
                </nav>
            </div>
        </header>
    </div>

    <p class="font-mono text-xs text-slate-500">Connecté (déconnexion = formulaire POST)</p>
    <div class="overflow-hidden rounded-lg border border-dashed border-slate-300">
        <header class="bg-linear-to-r from-sky-300 to-indigo-400 py-4 drop-shadow-sm">
            <div class="mx-auto flex max-w-[1152px] flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4">
                <a class="inline-flex items-center gap-3 text-[22.7px] leading-8 font-semibold tracking-[0.6px] text-slate-800" href="#">
                    <img class="block size-10" src="components_files/logo_fQxK.svg" width="40" height="40" alt="">
                    <span>Musicode</span>
                </a>
                <nav class="flex flex-wrap items-center gap-x-4 gap-y-2" aria-label="Navigation principale">
                    <a class="text-[13.6px] text-slate-800 underline underline-offset-4" href="#" aria-current="page">Catalogue</a>
                    <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="#">Ajouter une musique</a>
                    <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="#">Ma bibliothèque</a>
                    <a class="text-[13.6px] text-slate-800 underline-offset-4 hover:underline" href="#">Mon compte</a>
                    <form method="post" action="#">
                        <button type="button" class="cursor-pointer rounded-sm border border-slate-200 bg-white/60 px-3 py-1 text-[13.6px] leading-5 text-slate-800 shadow-sm hover:bg-white/85">Déconnexion</button>
                    </form>
                </nav>
            </div>
        </header>
    </div>
</section>

