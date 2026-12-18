#![allow(unused)]

pub mod read_grid;
pub mod read_file;

use std::io;
use crate::read_grid::read_grid;
use crate::read_grid::scan_straight_squares_from_this_pos;
use crate::read_grid::scan_rotated_squares_from_this_pos;

fn main() {
    let mut count = 0;
    let grid = read_grid();

    for (y, ln) in grid.iter().enumerate() {
        for (x, is_true) in ln.iter().enumerate() {
            if *is_true {
                count += scan_straight_squares_from_this_pos(&grid, y, x) + scan_rotated_squares_from_this_pos(&grid, y, x);
            }
        }
    }

    println!("{}", count);
}
