<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F824 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l2 = (($l1 > 1048575)) ? 20 : ((($l1 > 65535)) ? 16 : 12);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l1 >> ($l2 & 31)) & 15;
F88::run($l0, (($l3 < 10)) ? ($l3 | 48) : (($l3 + 55) & 0xFFFFFFFF));
$t0 = ($l2 === 0);
if ($t0) { break 2; }
$l3 = ($l2 + 4294967292) & 0xFFFFFFFF;
$t1 = ($l3 > $l2);
if ($t1) { break 3; }
$l2 = $l3;
continue 1;
}
} while (false);
return;
} while (false);
F38::run(1743309515, 44);
throw new \RuntimeException('wasm trap: unreachable');
}
}
