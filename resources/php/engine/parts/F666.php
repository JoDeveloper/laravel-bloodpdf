<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F666 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = 0;
do {
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$l6 = __add64($l5, -1);
$t2 = __loadI64($l0 + 16);
$l3 = $t2;
$t3 = __loadI64($l0 + 8);
$l7 = (int)(($l3 < -6917529027641081856));
$l3 = ($l7) ? ((__shru64($l3, 56)) & 31) : $t3;
$t4 = !__ltu64($l6, $l3);
if ($t4) { break 1; }
$l8 = __sub64($l3, $l5);
$t5 = __loadI32($l0);
$l9 = ($l7) ? $l0 : $t5;
$l10 = ($l9 + 1) & 0xFFFFFFFF;
$t6 = __loadI32($l1);
$l1 = ($l4) ? $l1 : $t6;
$l11 = ($l1 + 1) & 0xFFFFFFFF;
if ($l5 > 0 && $l5 <= 1024 && $l3 >= $l5
    && $l3 <= $__bloodpdfEngineN - $l9 && $l5 <= $__bloodpdfEngineN - $l1) {
    $needle = __mem_read($l1, $l5);
    for ($pos = 0; $pos <= $l8; $pos += 65536) {
        __deadline();
        $chunk = __mem_read($l9 + $pos, \min(65536 + $l5 - 1, $l3 - $pos));
        if (\str_contains(\strtolower($chunk), $needle)) return 1;
    }
    return 0;
}
$l5 = 0;
$t7 = __loadI328U($l1);
$l12 = $t7 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = __ltu64($l8, $l5);
if ($t8) { break 2; }
do {
$t9 = __loadI328U((($l9 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t9;
$t10 = (((((((($l1 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l1 | 32) : $l1) & 255) !== $l12);
if ($t10) { break 1; }
$l3 = $l6;
$l0 = $l10;
$l4 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t11 = (((int)(($l3 === 0))) === 0);
if ($t11) { break 1; }
$l2 = 1;
break 5;
} while (false);
$t12 = __loadI328U($l0);
$l1 = $t12;
$t13 = __loadI328U($l4);
$l7 = $t13;
$l3 = __add64($l3, -1);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t14 = ($l7 === ((((((($l1 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l1 | 32) : $l1) & 255));
if ($t14) { continue 1; }
break;
}
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
return $l2;
}
}
