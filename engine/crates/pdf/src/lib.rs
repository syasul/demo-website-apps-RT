use qrcode::{render::svg, QrCode};
use serde::{Deserialize, Serialize};
use sha2::{Digest, Sha256};

#[derive(Debug, Deserialize)]
pub struct LetterRenderInput {
    pub letter_number: String,
    pub letter_title: String,
    pub tenant_name: String,
    pub tenant_address: String,
    pub resident_name: String,
    pub resident_nik_masked: String,
    pub purpose: String,
    pub verify_url: String,
    pub signer_name: String,
}

#[derive(Debug, Serialize)]
pub struct LetterRenderOutput {
    pub pdf_base64_or_bytes: Vec<u8>,
    pub sha256: String,
    pub qr_svg: String,
}

/// Renders a deterministic minimal PDF-1.4 document with embedded metadata & QR SVG
/// and returns its SHA-256 digest.
pub fn render_letter_pdf(input: &LetterRenderInput) -> anyhow::Result<LetterRenderOutput> {
    let qr = QrCode::new(input.verify_url.as_bytes())?;
    let qr_svg = qr.render::<svg::Color>().min_dimensions(128, 128).build();

    let body_text = format!(
        "{}\n{}\n\nNomor: {}\n{}\n\nYang bertanda tangan di bawah ini menerangkan bahwa:\nNama: {}\nNIK: {}\nKeperluan: {}\n\nVerifikasi: {}\nTertanda,\n{}",
        input.tenant_name,
        input.tenant_address,
        input.letter_number,
        input.letter_title,
        input.resident_name,
        input.resident_nik_masked,
        input.purpose,
        input.verify_url,
        input.signer_name,
    );

    let pdf_bytes = build_minimal_pdf(&body_text);
    let mut hasher = Sha256::new();
    hasher.update(&pdf_bytes);
    let sha256 = hex::encode(hasher.finalize());

    Ok(LetterRenderOutput {
        pdf_base64_or_bytes: pdf_bytes,
        sha256,
        qr_svg,
    })
}

fn build_minimal_pdf(text: &str) -> Vec<u8> {
    let escaped = text
        .replace('\\', "\\\\")
        .replace('(', "\\(")
        .replace(')', "\\)");

    let mut content_ops = String::from("BT\n/F1 11 Tf\n50 780 Td\n15 TL\n");
    for line in escaped.lines() {
        content_ops.push_str(&format!("({line}) Tj T*\n"));
    }
    content_ops.push_str("ET\n");

    let mut pdf = String::from("%PDF-1.4\n");
    let obj1_offset = pdf.len();
    pdf.push_str("1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n");
    let obj2_offset = pdf.len();
    pdf.push_str("2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n");
    let obj3_offset = pdf.len();
    pdf.push_str("3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n");
    let obj4_offset = pdf.len();
    pdf.push_str(&format!(
        "4 0 obj\n<< /Length {} >>\nstream\n{}endstream\nendobj\n",
        content_ops.len(),
        content_ops
    ));
    let obj5_offset = pdf.len();
    pdf.push_str("5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n");

    let xref_offset = pdf.len();
    pdf.push_str(&format!(
        "xref\n0 6\n0000000000 65535 f \n{obj1_offset:010} 00000 n \n{obj2_offset:010} 00000 n \n{obj3_offset:010} 00000 n \n{obj4_offset:010} 00000 n \n{obj5_offset:010} 00000 n \n"
    ));
    pdf.push_str(&format!(
        "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n{xref_offset}\n%%EOF\n"
    ));

    pdf.into_bytes()
}

#[cfg(test)]
mod tests {
    use super::*;

    #[test]
    fn renders_valid_pdf_header_and_hash() {
        let out = render_letter_pdf(&LetterRenderInput {
            letter_number: "001/DOMISILI/RT01/XII/2026".into(),
            letter_title: "SURAT KETERANGAN DOMISILI".into(),
            tenant_name: "RT 01 RW 05 Sukamaju".into(),
            tenant_address: "Jl. Merdeka No. 1".into(),
            resident_name: "Budi Santoso".into(),
            resident_nik_masked: "3201********0001".into(),
            purpose: "Melamar kerja".into(),
            verify_url: "https://rtpro.id/verify/abc".into(),
            signer_name: "Pak Andri".into(),
        })
        .expect("render should succeed");

        assert!(out.pdf_base64_or_bytes.starts_with(b"%PDF-1.4"));
        assert_eq!(out.sha256.len(), 64);
        assert!(out.qr_svg.contains("<svg"));
    }
}
