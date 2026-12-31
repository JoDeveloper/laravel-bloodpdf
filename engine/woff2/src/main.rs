use std::io::{self, Read, Write};
use std::process::ExitCode;

// Keep compressed input and declared output within one modest bound before
// invoking the third-party decoder.
const LIMIT: usize = 12 * 1024 * 1024;

// Read one WOFF2 font from stdin. Only TrueType outlines work in the PDF worker.
fn main() -> ExitCode {
    let mut bytes = Vec::new();
    if io::stdin()
        .take((LIMIT + 1) as u64)
        .read_to_end(&mut bytes)
        .is_err()
        || !(48..=LIMIT).contains(&bytes.len())
        || !bytes.starts_with(b"wOF2\0\x01\0\0")
        || u32::from_be_bytes(bytes[16..20].try_into().unwrap()) as usize > LIMIT
    {
        return ExitCode::FAILURE;
    }

    match wuff::decompress_woff2(&bytes) {
        Ok(ttf) if ttf.len() <= LIMIT && io::stdout().lock().write_all(&ttf).is_ok() => {
            ExitCode::SUCCESS
        }
        _ => ExitCode::FAILURE,
    }
}
