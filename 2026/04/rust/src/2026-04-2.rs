#![allow(unused)]
pub mod read_file;
pub mod calc_min_instructions;

use crate::read_file::read_file_in_first_arg_as_lines;
use crate::calc_min_instructions::calc_min_instructions;

fn main() {
    let mut bar_code_final_boss: String = String::new();

    for bar_code in read_file_in_first_arg_as_lines() {
        bar_code_final_boss.push_str(&bar_code.unwrap());
    }

    println!("{}", calc_min_instructions(&bar_code_final_boss));
}
