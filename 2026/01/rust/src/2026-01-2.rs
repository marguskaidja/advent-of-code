mod heavy_lifting;

use crate::heavy_lifting::heavy_lifting;

fn main() {
    let result = heavy_lifting(true);

    println!("{result}");
}
