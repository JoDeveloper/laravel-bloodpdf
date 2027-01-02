<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2338 {
public static function run($l0, $l1, $l2, $l3) {
if (((namespace\__loadI328U($l0 + 457)))) { goto B2; }
if (((namespace\__loadI328U($l0 + 458)) & 1)) { goto B2; }
if (((((namespace\__loadI328U($l0 + 459)) & 1) === 0))) { goto B1; }
B2:
if (((($l3 & 1) === 0))) { goto B14; }
$l3 = (F2345::run($l1));
goto B13;
B14:
$l3 = (F2346::run($l1));
B13:
namespace\__storeI32($l0 + 3100, $l3);
namespace\__storeI32($l0 + 3096, ($l3) ? $l2 : 4294967295);
B1:
}
}
