<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1431 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B6; }
$t2 = (namespace\__loadI328U($l1));
if ($t2 === 0) { goto B15; } elseif ($t2 === 1) { goto B14; } elseif ($t2 === 2) { goto B13; } elseif ($t2 === 3) { goto B12; } else { goto B15; }
B15:
$t3 = namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF));
$t4 = namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF));
F1444::run($l0, $t3, $l3 - $t4, 1244352);
goto B11;
B14:
$t5 = namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF));
$t6 = namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF));
F1444::run($l0, $t5, $l3 - $t6, 1244184);
goto B11;
B13:
$l4 = (namespace\__loadF64((($l1 + 40) & 0xFFFFFFFF)));
$l5 = (namespace\__loadF64((($l1 + 48) & 0xFFFFFFFF)));
$l6 = (namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF)));
$l7 = (namespace\__loadF64((($l1 + 32) & 0xFFFFFFFF)));
$t11 = namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF));
$t12 = namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF));
F1444::run($l0, $t11, $l3 - $t12, 1244232);
F1444::run($l0, $l6, $l3 - $l7, 1244232);
F1444::run($l0, $l4, $l3 - $l5, 1244280);
goto B11;
B12:
namespace\f98($l0, 1094152, 2);
B11:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
B6:
}
}
