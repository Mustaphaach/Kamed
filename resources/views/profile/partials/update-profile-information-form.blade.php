<section>
    <header>
        <h2 class="text-xl font-bold text-gray-900">
            <i class="fas fa-user-circle text-[#144586] mr-2"></i>
            Informations du profil
        </h2>

        <p class="mt-2 text-sm text-gray-600">
            Mettez à jour les informations de votre compte et votre photo de profil.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- Profile Picture -->
        <div class="bg-gray-50 p-6 rounded-xl border-2 border-dashed border-gray-300">
            <x-input-label for="profile_picture" value="Photo de profil" class="text-base font-semibold" />
            <div class="mt-4 flex items-center space-x-6">
                <div class="relative">
                    <img id="profile-preview" 
                         src="{{ $user->profile_picture_url }}" 
                         alt="{{ $user->name }}" 
                         class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-lg">
                    <div class="absolute bottom-0 right-0 bg-[#144586] rounded-full p-2 shadow-lg">
                        <i class="fas fa-camera text-white"></i>
                    </div>
                </div>
                <div class="flex-1">
                    <input type="file" 
                           id="profile_picture" 
                           name="profile_picture" 
                           accept="image/*" 
                           onchange="previewImage(event)"
                           class="block w-full text-sm text-gray-600
                                  file:mr-4 file:py-3 file:px-6
                                  file:rounded-lg file:border-0
                                  file:text-sm file:font-semibold
                                  file:bg-[#144586] file:text-white
                                  hover:file:bg-[#1958ab] file:cursor-pointer
                                  file:transition-all file:shadow-md">
                    <p class="mt-2 text-xs text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        PNG, JPG ou GIF (MAX. 2MB). Votre photo sera enregistrée dans la base de données.
                    </p>
                </div>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('profile_picture')" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <x-input-label for="name" value="Nom complet" class="font-semibold" />
                <x-text-input id="name" 
                              name="name" 
                              type="text" 
                              class="mt-2 block w-full rounded-lg border-gray-300 focus:border-[#144586] focus:ring-[#144586]" 
                              :value="old('name', $user->name)" 
                              required 
                              autofocus 
                              autocomplete="name" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="username" value="Nom d'utilisateur" class="font-semibold" />
                <x-text-input id="username" 
                              name="username" 
                              type="text" 
                              class="mt-2 block w-full rounded-lg border-gray-300 focus:border-[#144586] focus:ring-[#144586]" 
                              :value="old('username', $user->username)" 
                              required 
                              autocomplete="username" />
                <x-input-error class="mt-2" :messages="$errors->get('username')" />
            </div>
        </div>

        <div>
            <x-input-label for="email" value="Adresse email" class="font-semibold" />
            <x-text-input id="email" 
                          name="email" 
                          type="email" 
                          class="mt-2 block w-full rounded-lg border-gray-300 focus:border-[#144586] focus:ring-[#144586]" 
                          :value="old('email', $user->email)" 
                          required 
                          autocomplete="email" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Votre adresse email n'est pas vérifiée.

                        <button form="send-verification" class="underline text-sm text-yellow-900 hover:text-yellow-700 font-semibold">
                            Cliquez ici pour renvoyer l'email de vérification.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            <i class="fas fa-check-circle mr-2"></i>
                            Un nouveau lien de vérification a été envoyé à votre adresse email.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="phone" value="Numéro de téléphone" class="font-semibold" />
            <x-text-input id="phone" 
                          name="phone" 
                          type="tel" 
                          class="mt-2 block w-full rounded-lg border-gray-300 focus:border-[#144586] focus:ring-[#144586]" 
                          :value="old('phone', $user->phone)" 
                          autocomplete="tel" 
                          placeholder="+212 6XX XXX XXX" />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        <div class="flex items-center justify-between pt-4 border-t">
            <div class="flex items-center gap-4">
                <button type="submit" class="inline-flex items-center px-6 py-3 bg-[#144586] text-white rounded-lg font-semibold hover:bg-[#1958ab] transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <i class="fas fa-save mr-2"></i>
                    Enregistrer les modifications
                </button>

                @if (session('status') === 'profile-updated')
                    <p
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 3000)"
                        class="text-sm text-green-600 font-semibold flex items-center"
                    >
                        <i class="fas fa-check-circle mr-2"></i>
                        Profil mis à jour avec succès!
                    </p>
                @endif
            </div>
        </div>
    </form>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profile-preview').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</section>
