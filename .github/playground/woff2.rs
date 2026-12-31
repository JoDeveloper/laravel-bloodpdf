// One isolated instance per font. JS fills the buffer, then reads the TTF back.
const LIMIT: usize = 2 * 1024 * 1024;

#[unsafe(no_mangle)]
pub static mut BUFFER: [u8; LIMIT] = [0; LIMIT];

#[unsafe(no_mangle)]
pub extern "C" fn decode(size: usize) -> usize {
    if !(48..=LIMIT).contains(&size) {
        return 0;
    }
    // SAFETY: the single-threaded wasm instance has no imports or reentrant calls.
    let buffer = unsafe { &mut *(&raw mut BUFFER) };
    if !buffer.starts_with(b"wOF2\0\x01\0\0")
        || u32::from_be_bytes(buffer[16..20].try_into().unwrap()) as usize > LIMIT
    {
        return 0;
    }
    match wuff::decompress_woff2(&buffer[..size]) {
        Ok(ttf) if ttf.len() <= LIMIT => {
            buffer[..ttf.len()].copy_from_slice(&ttf);
            ttf.len()
        }
        _ => 0,
    }
}
