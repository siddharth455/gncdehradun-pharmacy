<?php require "common/header.php" ?>
<style>
    
.pictureContainer {
	border: 1px solid #ccc;
	border-radius: 10px;
	overflow: hidden;
	box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
	transition: transform 0.3s ease-in-out;
	height: 620px;
	width: auto;
}
.pictureContainer img {
	margin: 10px;
}

.pictureContainer_text {
	background-color: #f8f9fa;
	padding: 20px;
}

.pictureContainer_content p {
	color: #333;
	font-size: 16px;
	line-height: 1.6;
}

/* PDF Tabs */
.approval-tabs {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 20px;
}

.approval-tabs button {
    padding: 10px 30px;
    font-size: 16px;
    cursor: pointer;
    border: none;
    background-color: #1ebeff;
    color: white;
}

.approval-tabs button:hover,
.approval-tabs button.active {
    background-color: #f56e10;
}

.pdf-viewer-container {
    display: none;
    width: 100%;
    max-width: 900px;
    margin: 0 auto 40px auto;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
    border-radius: 8px;
    overflow: hidden;
}

.pdf-viewer-container iframe {
    width: 100%;
    height: 750px;
    border: none;
    display: block;
}
</style>

<div class="banner-area about" style="background-image: url(assets/images/banner/3.webp);">
    <div class="d-table">
        <div class="d-table-cell">
            <div class="container">
                <div class="page-title-content">
                    <h1>APPROVALS</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt-4 mb-5">
    <div class="padding-section-equal-3">
        <div class="container-fluid ">
            <div class="row justify-content-center">
                <div class="col-xl-11" >
                    <div class="row justify-content-center animatedParent" data-sequence="500">
                        <div class="col-md-4  p-2">
                            <div class="mb-4 animated fadeInUpShort go" data-id="0">
                                <div class="pictureContainer d-flex flex-column align-items-center">
                                    <img src="assets/images/Pharmacy_Council_of_India Logo.webp" class="img-fluid" alt="Pharmacy Council of India">
                                    <div class="row pictureContainer_text mx-0">
                                        <div class="col-12 align-self-center">
                                            <h3 class="h5 mt-4 text-center">Pharmacy Council of India</h3>
                                            <div class="pictureContainer_content text-center">
                                                <p>The Pharmacy Act 1948 was enacted on 4.3.48 with the following preamble- "An Act to regulate the profession of pharmacy. Whereas it is expedient to make better provision for the regulation of the profession and practice of pharmacy and for that purpose to constitute Pharmacy Councils". The PCI was constituted on 9.8.49 under section 3 of the Pharmacy Act.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4  p-2">
                            <div class="mb-4 animated fadeInUpShort go" data-id="1">
                                <div class="pictureContainer d-flex flex-column align-items-center">
                                    <img src="assets/images/Uttarakhand_Technical_University_logo.webp" class="img-fluid" alt="Veer Madho Singh Bhandari Uttarakhand Technical University">
                                    <div class="row pictureContainer_text mx-0">
                                        <div class="col-12 align-self-center">
                                            <h3 class="h5 mt-4 text-center">Veer Madho Singh Bhandari Uttarakhand Technical University</h3>
                                            <div class="pictureContainer_content text-center">
                                                <p>(UGC Recognized-State Govt.&nbsp;University) UTU is a state technical university situated in Dehradun, Uttarakhand and is recognized by UGC. This was established on January 27th, 2005 under Uttarakhand Technical University Act 2005.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4  p-2">
                            <div class=" mb-4  animated fadeInUpShort go" data-id="2">
                                <div class="pictureContainer d-flex flex-column align-items-center">
                                    <img src="assets/images/UBTER.webp" class="img-fluid" alt="Uttarakhand Board of Technical Education Roorkee">
                                    <div class="row pictureContainer_text mx-0">
                                        <div class="col-12 align-self-center">
                                            <h3 class="h5 mt-4 text-center">Uttarakhand Board of Technical Education Roorkee</h3>
                                            <div class="pictureContainer_content text-center">
                                                <p>Uttarakhand Board of Technical Education has been set up by Act no 27 of 2003. This set up was done by Uttarakhand legislative assembly approved by the governor on January 13 th, 2004. This was notified on January 15 th, 2004. It provides assistance for the constitution and establishment of Board of Technical Education in Uttarakhand.<br>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Approval Letters Section -->
<div class="container-fluid mb-5">
    <h2 class="text-center mb-4">Approval Letters</h2>

    <div class="approval-tabs">
        <button id="pciBtn" onclick="showPDF('pci')" class="active">PCI Approval Letter</button>
        <button id="utuBtn" onclick="showPDF('utu')">UTU Approval Letter</button>
    </div>

    <div class="pdf-viewer-container" id="pciViewer" style="display: block;">
        <iframe src="assets/images/new/PCI-letter.pdf" title="PCI Approval Letter"></iframe>
    </div>

    <div class="pdf-viewer-container" id="utuViewer">
        <iframe src="assets/images/new/UTU-letter.pdf" title="UTU Approval Letter"></iframe>
    </div>
</div>

<script>
    function showPDF(type) {
        const pciViewer = document.getElementById('pciViewer');
        const utuViewer = document.getElementById('utuViewer');
        const pciBtn = document.getElementById('pciBtn');
        const utuBtn = document.getElementById('utuBtn');

        if (type === 'pci') {
            const isVisible = pciViewer.style.display === 'block';
            pciViewer.style.display = isVisible ? 'none' : 'block';
            utuViewer.style.display = 'none';
            pciBtn.classList.toggle('active', !isVisible);
            utuBtn.classList.remove('active');
        } else {
            const isVisible = utuViewer.style.display === 'block';
            utuViewer.style.display = isVisible ? 'none' : 'block';
            pciViewer.style.display = 'none';
            utuBtn.classList.toggle('active', !isVisible);
            pciBtn.classList.remove('active');
        }
    }
</script>

<?php require "common/footer.php" ?>