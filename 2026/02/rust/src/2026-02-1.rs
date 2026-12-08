mod calculate_distance;
mod read_file;

use std::io;
use std::io::Bytes;
use crate::calculate_distance::calculate_distance;
use crate::read_file::read_file_in_first_arg_as_bytes;

fn main() {
    let program: Vec<u8> = read_file_in_first_arg_as_bytes();

    println!("{}", calculate_distance(&program));
}
