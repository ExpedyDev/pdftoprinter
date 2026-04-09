<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>PDF Cloud Printer — Expedy</title>
	<style>
		/* ---------------------------------------------------------------
		   PDF to Cloud Printer — Pure CSS styling
		   Powered by Expedy — https://www.expedy.io
		   --------------------------------------------------------------- */

		*, *::before, *::after {
			box-sizing: border-box;
			margin: 0;
			padding: 0;
		}

		body {
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
			background-color: #f5f7fa;
			color: #333;
			line-height: 1.6;
			min-height: 100vh;
			display: flex;
			flex-direction: column;
			align-items: center;
			padding: 2rem 1rem;
		}

		.container {
			width: 100%;
			max-width: 520px;
			background: #fff;
			border-radius: 12px;
			box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
			padding: 2rem;
		}

		h1 {
			font-size: 1.5rem;
			font-weight: 700;
			margin-bottom: 0.25rem;
			color: #1a1a2e;
		}

		.subtitle {
			font-size: 0.875rem;
			color: #888;
			margin-bottom: 1.75rem;
		}

		.subtitle a {
			color: #4a6cf7;
			text-decoration: none;
		}

		.subtitle a:hover {
			text-decoration: underline;
		}

		label {
			display: block;
			font-size: 0.875rem;
			font-weight: 600;
			color: #444;
			margin-bottom: 0.4rem;
		}

		input[type="text"] {
			width: 100%;
			padding: 0.6rem 0.75rem;
			border: 1px solid #ddd;
			border-radius: 8px;
			font-size: 0.95rem;
			transition: border-color 0.2s;
			outline: none;
		}

		input[type="text"]:focus {
			border-color: #4a6cf7;
			box-shadow: 0 0 0 3px rgba(74, 108, 247, 0.12);
		}

		.separator {
			display: flex;
			align-items: center;
			margin: 1.25rem 0;
			color: #aaa;
			font-size: 0.8rem;
			text-transform: uppercase;
			letter-spacing: 0.05em;
		}

		.separator::before,
		.separator::after {
			content: "";
			flex: 1;
			height: 1px;
			background: #e0e0e0;
		}

		.separator::before { margin-right: 0.75rem; }
		.separator::after  { margin-left: 0.75rem; }

		.file-upload {
			position: relative;
			border: 2px dashed #d0d5dd;
			border-radius: 8px;
			padding: 1.25rem;
			text-align: center;
			cursor: pointer;
			transition: border-color 0.2s, background 0.2s;
		}

		.file-upload:hover {
			border-color: #4a6cf7;
			background: #f8f9ff;
		}

		.file-upload input[type="file"] {
			position: absolute;
			inset: 0;
			opacity: 0;
			cursor: pointer;
		}

		.file-upload-label {
			font-size: 0.9rem;
			color: #666;
		}

		.file-upload-label strong {
			color: #4a6cf7;
		}

		button[type="submit"] {
			width: 100%;
			margin-top: 1.5rem;
			padding: 0.7rem;
			background: #4a6cf7;
			color: #fff;
			border: none;
			border-radius: 8px;
			font-size: 1rem;
			font-weight: 600;
			cursor: pointer;
			transition: background 0.2s;
		}

		button[type="submit"]:hover {
			background: #3a5ce5;
		}

		button[type="submit"]:active {
			background: #2f4ed0;
		}

		.message {
			margin-top: 1.25rem;
			padding: 0.75rem 1rem;
			border-radius: 8px;
			font-size: 0.9rem;
		}

		.message.success {
			background: #eafbea;
			color: #1a7a1a;
			border: 1px solid #b6e6b6;
		}

		.message.error {
			background: #fdeaea;
			color: #a11;
			border: 1px solid #f0bfbf;
		}

		footer {
			margin-top: 2rem;
			font-size: 0.8rem;
			color: #aaa;
			text-align: center;
		}

		footer a {
			color: #4a6cf7;
			text-decoration: none;
		}

		footer a:hover {
			text-decoration: underline;
		}
	</style>
</head>
<body>

	<!--
		PDF to Cloud Printer — Web interface
		Sends text or uploaded PDF files to a remote printer via the Expedy Cloud Print API.
		More info: https://www.expedy.io
		Tutorial: https://docs.expedy.io/en/usb-cloud-printer-adapter/tutorials/print-a-pdf-from-your-computer-to-a-cloud-printer
		Raspberry Pi setup: https://docs.expedy.io/en/usb-cloud-printer-adapter/rpi-installation/installation-on-raspberry-pi
	-->

	<div class="container">
		<h1>PDF Cloud Printer</h1>
		<p class="subtitle">Send to your printer via <a href="https://www.expedy.io" target="_blank">Expedy</a></p>

		<form method="post" action="" enctype="multipart/form-data">
			<label for="text">Text to print</label>
			<input type="text" id="text" name="text" placeholder="Type your text here...">

			<div class="separator">or</div>

			<label>Upload PDF files</label>
			<div class="file-upload">
				<input type="file" id="files" name="files[]" multiple accept=".pdf">
				<div class="file-upload-label"><strong>Choose files</strong> or drag & drop PDF files here</div>
			</div>

			<button type="submit" name="submit">Print</button>
		</form>

		<?php
		// ---------------------------------------------------------------
		// PDF to Cloud Printer
		// Powered by Expedy — https://www.expedy.io
		// Documentation: https://docs.expedy.io
		// ---------------------------------------------------------------

		// Handle form submission
		if (isset($_POST['submit'])) {
			// Check that the user provided text or at least one file
			if (!empty($_POST['text']) || !empty($_FILES['files']['tmp_name'][0])) {
				// Retrieve the text entered by the user
				$text = $_POST['text'];

				// Generate a unique PDF filename using the current date and time
				$pdfName = "pdf_" . date('Ymd_His') . ".pdf";

				// Include the FPDF library (PDF generation) and FPDI (PDF import/merge)
				// FPDF: http://www.fpdf.org/
				// FPDI: https://www.setasign.com/products/fpdi/about/
				require('fpdf/fpdf.php');
				require('fpdi/src/autoload.php');

				// Create an FPDI instance (extends FPDF) with A6 page size (105 x 148 mm)
				$pdf = new \setasign\Fpdi\Fpdi('P', 'mm', array(105, 148));

				// Process uploaded PDF files
				if (!empty($_FILES['files']['tmp_name'][0])) {
					foreach ($_FILES['files']['tmp_name'] as $file) {
						if (!empty($file) && file_exists($file)) {
							// Import all pages from the uploaded PDF into the output document
							$pageCount = $pdf->setSourceFile($file);
							for ($pageNumber = 1; $pageNumber <= $pageCount; $pageNumber++) {
								$tplIdx = $pdf->importPage($pageNumber);
								$pdf->AddPage();
								$pdf->useTemplate($tplIdx);
							}
						}
					}
				}

				// If the user entered text, add a page with that text
				if (!empty($text)) {
					$pdf->AddPage();
					$pdf->SetFont('Arial','B',16);
					$pdf->Cell(40, 10, $text);
				}

				// Save the generated PDF to disk
				$pdf->Output('F', $pdfName);

				// Build the public URL for the generated PDF and send it to the Expedy Cloud Print API
				$file_url = 'https://' . $_SERVER['HTTP_HOST'] . '/' . $pdfName;
				sendToExpedyPrinter($file_url);
				echo '<div class="message success">Your files have been sent to the printer!</div>';
			} else {
				echo '<div class="message error">No text or PDF file provided.</div>';
			}
		}

		/**
		 * Send a PDF to a remote printer via the Expedy Cloud Print API.
		 *
		 * API documentation: https://www.expedy.io
		 * Raspberry Pi setup: https://docs.expedy.io/en/usb-cloud-printer-adapter/rpi-installation/installation-on-raspberry-pi
		 *
		 * @param string $file_url Public URL of the PDF file to print
		 */
		function sendToExpedyPrinter($file_url) {
			// Your printer UID from the Expedy dashboard — https://www.expedy.io
			$printer_uid = 'ENTER YOUR PRINTER UID';

			// Payload: the PDF URL to print and an origin tag for tracking
			$data = array(
				'usb_msg' => $file_url,
				'origin' => 'Your defined origin tag.. a uri, a name ..'
			);

			// Configure the cURL request to the Expedy Cloud Print API
			$options = array(
				CURLOPT_URL => "https://www.expedy.fr/api/v2/devices/" . $printer_uid . "/usb/4/print",
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => "",
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 30,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => "POST",
				CURLOPT_POSTFIELDS => json_encode($data),
				CURLOPT_HTTPHEADER => array(
					"Accept: application/json",
					// Your API credentials — format: token:secretkey
					"Authorization: xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx:xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
					"Content-Type: application/json"
				),
			);

			// Execute the API request
			$curl = curl_init();
			curl_setopt_array($curl, $options);
			$response = curl_exec($curl);
			$err = curl_error($curl);
			curl_close($curl);

			if ($err) {
				echo '<div class="message error">cURL Error: ' . htmlspecialchars($err) . '</div>';
			} else {
				echo $response;
			}
		}
		?>
	</div>

	<footer>
		Powered by <a href="https://www.expedy.io" target="_blank">Expedy</a> &middot;
		<a href="https://docs.expedy.io/en/usb-cloud-printer-adapter/tutorials/print-a-pdf-from-your-computer-to-a-cloud-printer" target="_blank">Tutorial</a> &middot;
		<a href="https://docs.expedy.io/en/usb-cloud-printer-adapter/rpi-installation/installation-on-raspberry-pi" target="_blank">Raspberry Pi setup</a>
	</footer>

</body>
</html>
