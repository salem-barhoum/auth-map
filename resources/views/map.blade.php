<h2>Google Map</h2>
<p id="error"></p>

<div id="map" style="height:500px;"></div>

<script
  src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDdyE2CpYdQrC8y4r3vLqFucjNW0mJf-ec&callback=initMap"
  async
  defer>
</script>

<script>
    let userLocation;
function initMap() {
    if (!navigator.geolocation) {
        document.getElementById('error').innerText =
            'Geolocation not supported';
        return;
    }

    navigator.geolocation.getCurrentPosition(showMap, denied);
}

function showMap(position) {
     userLocation = {
        lat: position.coords.latitude,
        lng: position.coords.longitude
    };

    const map = new google.maps.Map(document.getElementById("map"), {
        zoom: 13,
        center: userLocation
    });

    new google.maps.Marker({
        position: userLocation,
        map,
        title: "You are here"
    });

fetch(`/api/map?lat=${userLocation.lat}&lng=${userLocation.lng}`)
        .then(res => res.json())
        .then(hotels => {
            hotels.forEach(hotel => {
                new google.maps.Marker({
                    position: { lat: hotel.latitude, lng: hotel.longitude },
                    map,
                    title: hotel.name
                });
            });
}).catch(error => { 
    console.error('Error fetching hotels:', error);
});
}
function denied() {
    document.getElementById('error').innerText =
        'Location permission denied';
}
</script>
