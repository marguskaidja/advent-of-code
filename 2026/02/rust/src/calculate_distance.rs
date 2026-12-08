pub fn calculate_distance(program: &Vec<u8>) -> u64 {
    let mut distance_cur_code: i8;
    let mut distance_prev_code: i8 = 0;
    let mut distance_sum: u64 = 0;

    for ch in program {
        match *ch as char {
            'r' => distance_cur_code = 0,
            'o' => distance_cur_code = 1,
            'y' => distance_cur_code = 2,
            'g' => distance_cur_code = 3,
            'b' => distance_cur_code = 4,
            'v' => distance_cur_code = 5,
            _ => {
                println!("Invalid instruction '{}'", *ch as char);
                panic!();
            }
        }

        let mut segment = distance_cur_code - distance_prev_code;

        if segment <= 0 {
            segment += 6;
        }

        distance_sum += (segment as u64);

        distance_prev_code = distance_cur_code;
    }

    distance_sum
}