var wcm = new WebCamera({
  //If "videoTag" is omitted, it is generated automatically
  constraints: {
      video: {
          width: 320,
          height: 240
      }
  }
});


var container = document.getElementById("webcame");
var videoTag = wcm.getVideoTag();
container.appendChild(videoTag);

wcm.startCamera();



var btnStop = document.getElementById("stop");
btnStop.addEventListener("click", function () {
  wcm.stopCamera();
});



var btnGrabFrame = document.getElementById("grabFrame");
btnGrabFrame.addEventListener("click", function () {
  wcm.setUseImageCaptureAPI(true);
  wcm.grabFrame().then(function (imageBitmap) {
      var canvas = document.getElementById("canvas");
      canvas.width = imageBitmap.width;
      canvas.height = imageBitmap.height;
      var ctx = canvas.getContext("2d");
      ctx.drawImage(imageBitmap, 0, 0);
      start()
  });
});

var btnTakePhoto = document.getElementById("takePhoto");
btnTakePhoto.addEventListener("click", function () {
  wcm.setUseImageCaptureAPI(true);
  wcm.takePhoto()
      .then(function (blob) {
          return window.createImageBitmap(blob);
      })
      .then(function (imageBitmap) {

          var canvas = document.getElementById("canvas");
          canvas.width = imageBitmap.width;
          canvas.height = imageBitmap.height;
          var ctx = canvas.getContext("2d");
          ctx.drawImage(imageBitmap, 0, 0);
      });

});


var btnContStart = document.getElementById("continuousStart");
btnContStart.addEventListener("click", function () {

  var canvas = document.getElementById("canvas");

  //continuous capture with specfied size
  wcm.setOnSnapShotCallback(function (imageBitmap) {
      canvas.width = imageBitmap.width;
      canvas.height = imageBitmap.height;
      var ctx = canvas.getContext("2d");
      ctx.drawImage(imageBitmap, 0, 0);

  });

});

var btnContEnd = document.getElementById("continuousStop");
btnContEnd.addEventListener("click", function () {
  wcm.setOnSnapShotCallback(null);
});


var cbFlipImage = document.getElementById("flipImage");
cbFlipImage.addEventListener("click", function () {
  wcm.setFlipImageEnabled(cbFlipImage.checked);
});


var btnCapture = document.getElementById("capture");



Promise.all([
  faceapi.nets.ssdMobilenetv1.loadFromUri("/tutorial/face-matching/models"),
  faceapi.nets.faceRecognitionNet.loadFromUri("/tutorial/face-matching/models"),
  faceapi.nets.faceLandmark68Net.loadFromUri('/tutorial/face-matching/models'),
  faceapi.nets.tinyFaceDetector.loadFromUri('/tutorial/face-matching/models'),
])

async function start() {
  const container = document.createElement('div')
  container.style.position = 'relative'
  document.body.append(container)
  
  const labeledFaceDescriptors = await loadLabeledImages()
  const faceMatcher = new faceapi.FaceMatcher(labeledFaceDescriptors, 0.6)
  let image

  document.body.append('Loaded');

  
    const img = document.getElementById('canvas')

    ///const displaySize = { width: image.width, height: image.height }
    //faceapi.matchDimensions(canvas, displaySize)
    //const detections = await faceapi.detectAllFaces(image).withFaceLandmarks().withFaceDescriptors()
    let detections = await faceapi
    .detectAllFaces(img)
    .withFaceLandmarks()
    .withFaceDescriptors()
    //.withFaceExpressions()
    const canvas = $('#reflay').get(0)
    faceapi.matchDimensions(canvas, img)
    
    /*const detections = await faceapi
      .detectAllFaces(image)
      .withFaceLandmarks()
      .withFaceDescriptors();*/
    const resizedDetections = faceapi.resizeResults(detections, img)
    
    const results = resizedDetections.map(d => faceMatcher.findBestMatch(d.descriptor))
    results.forEach((result, i) => {
      const box = resizedDetections[i].detection.box
      //const drawBox = new faceapi.draw.DrawBox(box, { label: result.toString() })
      const drawBox = new faceapi.draw.DrawBox(box, {
        label: result,
        boxColor: "#e60000",
      });
      drawBox.draw(canvas);

      const no_ID_orang = result._label.toString();
      alert(no_ID_orang);
      if(detections.length > 0) {
        if(no_ID_orang == 'widodo'){
          alert('Wajah sesuai');
        }else{
          alert('Wajah tidak sesuai');
        }
      }

  

   
  })
}

function loadLabeledImages() {
  const labels = ['bondan', 'miftah', 'umar', 'wawan', 'widodo']
  return Promise.all(
    labels.map(async label => {
      const descriptions = []
      for (let i = 1; i <= 2; i++) {
        const img = await faceapi.fetchImage(`./labeled_images/${label}/${i}.png`)
        const detections = await faceapi.detectSingleFace(img).withFaceLandmarks().withFaceDescriptor()
        descriptions.push(detections.descriptor)
      }

      return new faceapi.LabeledFaceDescriptors(label, descriptions)
    })
  )
}
