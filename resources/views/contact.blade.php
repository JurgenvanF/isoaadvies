<x-app-layout>
    <x-slot name="header">
    <div id="headerdiv">
      <div id="titlediv">
        <h1>Afspraak</h1>
        <h2>
          Maak nu een afspraak!
        </h2>
      </div>
    </div>
    </x-slot>

    <title>Afspraak | IsoAadvies</title>

    @if (Auth::guest())
    <div id="bodydiv">
      <h1 id="contacth1">
        Voor vragen kunt u mailen naar
        <a href="mailto:isoaadvies@gmail.com" class="bluehover">isoaadvies@gmail.com</a>
        <br /><br />
        Of
      </h1>
      <a href="contact/create">
        <div id="contactbutton">
          <p id="contactbuttontext">Maak nu een afspraak</p>
        </div>
      </a>
      <div id="contactimagediv">
        <img src="/pictures/contact.jpg" alt="Logo" id="contactimage" />
      </div>
    </div>
    @endif

    @if (Auth::check())
    <div id="bodydiv">
    </div>
            @endif
</x-app-layout>
