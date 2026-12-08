mod calculate_distance;
mod read_file;

use std::io;
use std::io::Bytes;
use crate::calculate_distance::calculate_distance;
use crate::read_file::read_file_in_first_arg_as_bytes;
use std::cmp::*;

fn main() {
    let mut program: Vec<u8> = read_file_in_first_arg_as_bytes();

    // each instruction gets assigned an priority number for later sorting so that the
    // instructions with more distance move at the beginning and instructions with less distance 
    // move to the end of program
    let idx = |instruction: &u8| -> u8 {
        match *instruction as char {
            'r' => 0,
            'o' => 5,
            'y' => 4,
            'g' => 3,
            'b' => 2,
            'v' => 1,
            _ => {
                println!("Invalid instruction '{}'", *instruction as char);
                panic!();
            }
        }
    };

    // rearrange program by sorting the instructions
    program.sort_by (|a, b| idx(a).cmp(&idx(b)));

    println!("{}", calculate_distance(&program));
}
