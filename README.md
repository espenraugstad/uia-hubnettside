# HUB-nettside

Dette repoet inneholder diverse ting som er brukt på [læringsdesignhuben ved UiA sine nettsider](https://www.uia.no/intranett/arbeidsstotte/undervisningsstotte/leringsdesign-hub/).

## Innhold

Her kommer en kort beskrivelse av de ulike filene.

### contact_backend/contact.php

Koden som ligger på en server og tar i mot forespørsler fra kontaktskjemaet. Fra serveren videresendes de til Power Automate. Dette er gjeldende versjon. Lenken til flyten som skal motta dataene må manuelt legges inn i variabelen $flow_url for at koden skal fungere.

### contact_backend/logger.php

En fil som ble brukt i utviklingen av backend-koden.

### contact_backend/msg.php

Den første testversjonen av koden til serveren. Ikke lenger i bruk i prod.

### flip/activities.csv

En liste over ulike aktiviteter. Denne leses andre steder og brukes til å liste opp aktiviteter på nettsiden.

### flip/flip.html

En side som lister aktiviteter fra acitivties.csv-filen som flip-cards.

### arkitektur.pptx

Denne inneholder en skjematisk oversikt over arkitekturen til de ulike kontaktskjema-versjonene (en med egen front-end, og en basert på Nettskjema).

### contact_chat.html

En mulig frontend til kontaktskjema. Denne har vi gått bort fra.

### contact_min.html

Et minimalt kontaktskjema. Dette er gjeldende versjon.

### how_we_work.html

Et forslag til hvordan vi kunne strukturert noen punkter som bokser i et grid i stedet for som en lineær prosess.