function autoResizeDiv() {
  document.getElementById("map").style.height = window.innerHeight + "px";
}
window.onresize = autoResizeDiv;
autoResizeDiv();

const defaultLocation = [35.699, 51.338];
const defaultZoom = 13;
var myMap = L.map("map", {
  
  preferCanvas: true

}).setView(defaultLocation, defaultZoom);


L.tileLayer(
  // "https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw",
  "http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}",
  {
    maxZoom: 18,
    //attribution:'Map data &copy; <a href="https://www.techroot.ir/">TCR</a> contributors, ',
    // id: "mapbox/streets-v11",
    // tileSize: 512,
    // zoomOffset: -1,
    subdomains:['mt0','mt1','mt2','mt3']
  }
).addTo(myMap);



    var osm = L.tileLayer("http://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png");
var sat = L.tileLayer("https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}");
var GoogleMap = L.tileLayer('https://mt1.google.com/vt/lyrs=r&x={x}&y={y}&z={z}');
// var GoogleHybrid = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}');
var GoogleHybrid = L.tileLayer('http://mt2.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}');
var GoogleSatellite = L.tileLayer('http://www.google.cn/maps/vt?lyrs=s@189&gl=cn&x={x}&y={y}&z={z}');

var darkmode = L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw',{id: 'mapbox/dark-v10',maxZoom: 18,tileSize: 512,zoomOffset: -1});
var dfm = L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw',{id: 'mapbox/streets-v11',maxZoom: 18,tileSize: 512,zoomOffset: -1});

    var baseMaps = {
        // "DefaultMap": dfm,
        "OpenStreetMap": osm,
        // "SatelliteMap": sat, با فیلتر شکن
        "Google-Map":  GoogleMap,
        "Google-Hybrid": GoogleHybrid,
        "Google-Satellite": GoogleSatellite
    };
    var overly = {
      // "DarkMode": darkmode
    }

    L.control.layers(baseMaps,overly,{
      position:'topleft'
    }).addTo(myMap);




    





// start draw
    
    /*  drawnItems = L.featureGroup().addTo(myMap);
    L.control.layers({
      'drawlayer': drawnItems
    }, {
      position: 'topleft',
      collapsed: false
    }).addTo(myMap);


    myMap.addControl(new L.Control.Draw({
      edit: {
        featureGroup: drawnItems,
        poly: {
          allowIntersection: false
        }
      },
      draw: {
        polygon: {
          allowIntersection: false,
          showArea: true,
          drawError: {
            color: '#ff1d1d', // Color the shape will turn when intersects
            message: '<strong>Oh snap!<strong> you can\'t draw that!' // Message that will show when intersect
          },
          shapeOptions: {
            color: '#97009c'
          }
        },
        // disable toolbar item by setting it to false
        polyline: false,
        circle: false, // Turns off this drawing tool
        rectangle: false,
        marker: false,
        circlemarker: false,
      }
    }));

    myMap.on(L.Draw.Event.CREATED, function(event) {
      var layer = event.layer;

      drawnItems.addLayer(layer);
    });*/
// end draw




var current_position, current_accuracy;
myMap.on("locationfound", function (e) {
  if (current_position) {
    myMap.removeLayer(current_position);
    myMap.removeLayer(current_accuracy);
  }
  var radius = e.accuracy;
  current_position = L.marker(e.latlng)
    .addTo(myMap)
    .bindPopup("دقت تقریبی " + radius + " متر ")
    .openPopup();
  current_accuracy = L.circle(e.latlng, radius).addTo(myMap);
});
myMap.on("locationerror", function (e) {
  alert(e.message);
});

//wrap map.locate in function
function locate() {
  myMap.locate({ setView: true, maxZoom: defaultZoom });
}

// call locate every 5 seconds ... forever
// setInterval(locate,5000);

// for direction line

function getArrows(arrLatlngs, color, arrowCount, mapObj) {
  if (
    typeof arrLatlngs === undefined ||
    arrLatlngs == null ||
    !arrLatlngs.length ||
    arrLatlngs.length < 2
  )
    return [];

  if (typeof arrowCount === "undefined" || arrowCount == null) arrowCount = 1;

  if (typeof color === "undefined" || color == null) color = "";
  else color = "color:" + color;

  var result = [];
  for (var i = 1; i < arrLatlngs.length; i++) {
    var icon = L.divIcon({
      className: "arrow-icon",
      bgPos: [5, 5],
      html:
        '<div style="' +
        color +
        ";transform: rotate(" +
        getAngle(arrLatlngs[i - 1], arrLatlngs[i], -1).toString() +
        'deg)">▶</div>',
    });
    for (var c = 1; c <= arrowCount; c++) {
      result.push(
        L.marker(
          myMidPoint(
            arrLatlngs[i],
            arrLatlngs[i - 1],
            c / (arrowCount + 1),
            mapObj
          ),
          { icon: icon }
        )
      );
    }
  }
  return result;
}

function getAngle(latLng1, latlng2, coef) {
  var dy = latlng2[0] - latLng1[0];
  var dx = Math.cos((Math.PI / 180) * latLng1[0]) * (latlng2[1] - latLng1[1]);
  var ang = (Math.atan2(dy, dx) / Math.PI) * 180 * coef;
  return ang.toFixed(2);
}

function myMidPoint(latlng1, latlng2, per, mapObj) {
  if (!mapObj) throw new Error("map is not defined");

  var halfDist,
    segDist,
    dist,
    p1,
    p2,
    ratio,
    points = [];

  p1 = mapObj.project(new L.latLng(latlng1));
  p2 = mapObj.project(new L.latLng(latlng2));

  halfDist = distanceTo(p1, p2) * per;

  if (halfDist === 0) return mapObj.unproject(p1);

  dist = distanceTo(p1, p2);

  if (dist > halfDist) {
    ratio = (dist - halfDist) / dist;
    var res = mapObj.unproject(
      new Point(p2.x - ratio * (p2.x - p1.x), p2.y - ratio * (p2.y - p1.y))
    );
    return [res.lat, res.lng];
  }
}

function distanceTo(p1, p2) {
  var x = p2.x - p1.x,
    y = p2.y - p1.y;

  return Math.sqrt(x * x + y * y);
}

function toPoint(x, y, round) {
  if (x instanceof Point) {
    return x;
  }
  if (isArray(x)) {
    return new Point(x[0], x[1]);
  }
  if (x === undefined || x === null) {
    return x;
  }
  if (typeof x === "object" && "x" in x && "y" in x) {
    return new Point(x.x, x.y);
  }
  return new Point(x, y, round);
}

function Point(x, y, round) {
  this.x = round ? Math.round(x) : x;
  this.y = round ? Math.round(y) : y;
}

// for direction live marker
// ("use strict");

(function (root, factory) {
  if (typeof define === "function" && define.amd) {
    define(["leaflet"], factory);
  } else if (typeof exports === "object") {
    module.exports = factory(require("leaflet"));
  } else {
    factory(window.L);
  }
})(this, function (L) {
  L.Canvas.include({
    _updateImg(layer) {
      const { img } = layer.options;
      const p = layer._point.round();
      p.x += img.offset.x;
      p.y += img.offset.y;
      if (img.rotate) {
        this._ctx.save();
        this._ctx.translate(p.x, p.y);
        this._ctx.rotate((img.rotate * Math.PI) / 180);
        this._ctx.drawImage(
          img.el,
          -img.size[0] / 2,
          -img.size[1] / 2,
          img.size[0],
          img.size[1]
        );
        this._ctx.restore();
      } else {
        this._ctx.drawImage(
          img.el,
          p.x - img.size[0] / 2,
          p.y - img.size[1] / 2,
          img.size[0],
          img.size[1]
        );
      }
    },
  });

  const angleCrds = (map, prevLatlng, latlng) => {
    if (!latlng || !prevLatlng) return 0;
    const pxStart = map.project(prevLatlng);
    const pxEnd = map.project(latlng);
    return (
      (Math.atan2(pxStart.y - pxEnd.y, pxStart.x - pxEnd.x) / Math.PI) * 180 -
      90
    );
  };

  const defaultImgOptions = {
    rotate: 0,
    size: [40, 40],
    offset: { x: 0, y: 0 },
  };

  const CanvasMarker = L.CircleMarker.extend({
    _updatePath() {
      if (!this.options.img || !this.options.img.url) return;
      if (!this.options.img.el) {
        this.options.img = { ...defaultImgOptions, ...this.options.img };
        this.options.img.rotate += angleCrds(
          this._map,
          this.options.prevLatlng,
          this._latlng
        );
        const img = document.createElement("img");
        img.src = this.options.img.url;
        this.options.img.el = img;
        img.onload = () => {
          this.redraw();
        };
        img.onerror = () => {
          this.options.img = null;
        };
      } else {
        this._renderer._updateImg(this);
      }
    },
  });

  L.canvasMarker = function (...options) {
    return new CanvasMarker(...options);
  };
});

/**  Gregorian & Jalali (Hijri_Shamsi,Solar) Date Converter Functions
Author: JDF.SCR.IR =>> Download Full Version :  http://jdf.scr.ir/jdf
License: GNU/LGPL _ Open Source & Free :: Version: 2.81 : [2020=1399]
---------------------------------------------------------------------
355746=361590-5844 & 361590=(30*33*365)+(30*8) & 5844=(16*365)+(16/4)
355666=355746-79-1 & 355668=355746-79+1 &  1595=605+990 &  605=621-16
990=30*33 & 12053=(365*33)+(32/4) & 36524=(365*100)+(100/4)-(100/100)
1461=(365*4)+(4/4) & 146097=(365*400)+(400/4)-(400/100)+(400/400)  */

function gregorian_to_jalali(gy, gm, gd) {
  var g_d_m, jy, jm, jd, gy2, days;
  g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
  gy2 = gm > 2 ? gy + 1 : gy;
  days =
    355666 +
    365 * gy +
    ~~((gy2 + 3) / 4) -
    ~~((gy2 + 99) / 100) +
    ~~((gy2 + 399) / 400) +
    gd +
    g_d_m[gm - 1];
  jy = -1595 + 33 * ~~(days / 12053);
  days %= 12053;
  jy += 4 * ~~(days / 1461);
  days %= 1461;
  if (days > 365) {
    jy += ~~((days - 1) / 365);
    days = (days - 1) % 365;
  }
  if (days < 186) {
    jm = 1 + ~~(days / 31);
    jd = 1 + (days % 31);
  } else {
    jm = 7 + ~~((days - 186) / 30);
    jd = 1 + ((days - 186) % 30);
  }
  return [jy, jm, jd];
}

function jalali_to_gregorian(jy, jm, jd) {
  var sal_a, gy, gm, gd, days;
  jy += 1595;
  days =
    -355668 +
    365 * jy +
    ~~(jy / 33) * 8 +
    ~~(((jy % 33) + 3) / 4) +
    jd +
    (jm < 7 ? (jm - 1) * 31 : (jm - 7) * 30 + 186);
  gy = 400 * ~~(days / 146097);
  days %= 146097;
  if (days > 36524) {
    gy += 100 * ~~(--days / 36524);
    days %= 36524;
    if (days >= 365) days++;
  }
  gy += 4 * ~~(days / 1461);
  days %= 1461;
  if (days > 365) {
    gy += ~~((days - 1) / 365);
    days = (days - 1) % 365;
  }
  gd = days + 1;
  sal_a = [
    0,
    31,
    (gy % 4 === 0 && gy % 100 !== 0) || gy % 400 === 0 ? 29 : 28,
    31,
    30,
    31,
    30,
    31,
    31,
    30,
    31,
    30,
    31,
  ];
  for (gm = 0; gm < 13 && gd > sal_a[gm]; gm++) gd -= sal_a[gm];
  return [gy, gm, gd];
}

$(document).ready(function () {});
