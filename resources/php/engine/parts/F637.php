<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F637 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
if (((((int)(((namespace\__loadI64((($l1 + 3256) & 0xFFFFFFFF))) === 0))) === 0))) { goto B2; }
namespace\__storeI328($l0 + 24, 0);
goto B1;
B2:
if ((((namespace\__loadI328U($l2)) === 0))) { goto B9; }
F809::run($l0, $l1, ($l2 + 8) & 0xFFFFFFFF, $l3, $l4, $l5);
return;
B9:
namespace\__storeI328($l0 + 24, 0);
B1:
namespace\__storeI64($l0 + 16, $l5);
namespace\__storeF64($l0 + 8, $l4);
namespace\__storeF64($l0, $l3);
}
}
