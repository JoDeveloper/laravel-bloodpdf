<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F333 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t1 = ((\ord($__bloodpdfEngineM[$addr])) + 4294967287) & 0xFFFFFFFF;
if ($t1 === 0) { goto B9; } elseif ($t1 === 1) { goto B1; } elseif ($t1 === 2) { goto B1; } elseif ($t1 === 3) { goto B1; } elseif ($t1 === 4) { goto B8; } elseif ($t1 === 5) { goto B7; } elseif ($t1 === 6) { goto B1; } elseif ($t1 === 7) { goto B1; } elseif ($t1 === 8) { goto B1; } elseif ($t1 === 9) { goto B1; } elseif ($t1 === 10) { goto B6; } elseif ($t1 === 11) { goto B5; } elseif ($t1 === 12) { goto B4; } elseif ($t1 === 13) { goto B1; } elseif ($t1 === 14) { goto B1; } elseif ($t1 === 15) { goto B3; } elseif ($t1 === 16) { goto B2; } else { goto B1; }
B9:
$t2 = namespace\__loadI32($l0 + 16);
$t3 = namespace\__loadI64($l0 + 24);
$t4 = namespace\__loadI64($l0 + 32);
F349::run($t2, $t3, $t4);
return;
B8:
F3125::run(($l0 + 8) & 0xFFFFFFFF);
return;
B7:
$t5 = namespace\__loadI32($l0 + 8);
$t6 = namespace\__loadI64($l0 + 16);
$t7 = namespace\__loadI64($l0 + 24);
F1857::run($t5, $t6, $t7);
return;
B6:
F2060::run(($l0 + 104) & 0xFFFFFFFF);
return;
B5:
F2060::run(($l0 + 160) & 0xFFFFFFFF);
return;
B4:
F2060::run(($l0 + 104) & 0xFFFFFFFF);
return;
B3:
F1570::run(($l0 + 8) & 0xFFFFFFFF);
return;
B2:
F125::run(($l0 + 8) & 0xFFFFFFFF);
B1:
}
}
