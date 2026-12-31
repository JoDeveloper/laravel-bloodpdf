<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2115 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
do {
do {
$t0 = ($l0 !== 0);
if ($t0) { break 1; }
$l0 = (__ltu64(64, $l1)) ? $l1 : 64;
break 2;
} while (false);
$l0 = (($l0 < 0)) ? $l1 : ($l0 << (1 & 63));
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t1 = !__ltu64($l0, $l1);
if ($t1) { break 1; }
$t2 = ($l0 >= 0);
if ($t2) { break 2; }
$l0 = $l1;
} while (false);
$s0 = $l0;
return $s0;
} while (false);
$l0 = $l0 << (1 & 63);
continue 1;
}
return $s0;
}
}
