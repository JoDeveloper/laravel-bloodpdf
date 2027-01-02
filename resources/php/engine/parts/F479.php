<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F479 {
public static function run($l0) {
$t0 = namespace\__loadI32($l0);
$t1 = namespace\__loadI64($l0 + 8);
$t2 = namespace\__loadI64($l0 + 16);
F2937::run($t0, $t1, $t2);
$t3 = namespace\__loadI32($l0 + 24);
$t4 = namespace\__loadI64($l0 + 32);
$t5 = namespace\__loadI64($l0 + 40);
F3278::run($t3, $t4, $t5);
$t6 = namespace\__loadI32($l0 + 48);
$t7 = namespace\__loadI64($l0 + 56);
$t8 = namespace\__loadI64($l0 + 64);
F3303::run($t6, $t7, $t8);
F408::run(($l0 + 72) & 0xFFFFFFFF);
F3304::run(($l0 + 96) & 0xFFFFFFFF);
F2925::run(($l0 + 120) & 0xFFFFFFFF);
F3304::run(($l0 + 144) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 184)) === 0))) { goto B17; }
namespace\f80((namespace\__loadI6432U($l0 + 168)));
B17:
if ((((namespace\__loadI64($l0 + 208)) === 0))) { goto B24; }
namespace\f80((namespace\__loadI6432U($l0 + 192)));
B24:
}
}
