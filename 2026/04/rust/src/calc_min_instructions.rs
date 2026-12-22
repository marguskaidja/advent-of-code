pub fn calc_min_instructions(bar_code: &String) -> usize {

    let bar_code = bar_code.as_bytes();
    let len_bar_code = bar_code.len();
    let try_len = 0;

    for try_len in (1..len_bar_code) {
        let mut pattern_pos = 0;
        let mut min_length: Option<usize> = Some(try_len);
        let mut pattern: Vec<u8> = Vec::from(&bar_code[..try_len]);

        for i in (try_len..len_bar_code) {
            if pattern[pattern_pos] == '?' as u8 {
                pattern[pattern_pos] = bar_code[i];
            }

            if bar_code[i] != '?' as u8 && pattern[pattern_pos] != bar_code[i] {
                min_length = None;
                break;
            }

            pattern_pos += 1;

            if pattern_pos >= try_len {
                pattern_pos = 0
            }
        }

        if min_length.is_some()  {
            return min_length.unwrap();
        }
    }

    len_bar_code
}