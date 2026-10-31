<?php


use App\Http\Controllers\MemberController;

Route::get('/', [MemberController::class, 'index'])->name('member.index');
Route::get('/member', [MemberController::class, 'index'])->name('member.index');
Route::post('/member/save', [MemberController::class, 'storeOrUpdate'])->name('member.save');
Route::get('/member/delete/{id}', [MemberController::class, 'destroy'])->name('member.destroy');