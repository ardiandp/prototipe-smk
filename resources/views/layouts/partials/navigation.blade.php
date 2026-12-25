<nav class="mt-2" aria-label="Main navigation">
    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
        <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <p>Dashboard</p>
            </a>
        </li>

        @auth
            @canany(['view.departments', 'view.competencies', 'view.education-levels', 'view.classes', 'view.classrooms', 'view.subjects'])
                <li class="nav-item {{ request()->routeIs('departments.*', 'competencies.*', 'education-levels.*', 'classes.*', 'classrooms.*', 'subjects.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('departments.*', 'competencies.*', 'education-levels.*', 'classes.*', 'classrooms.*', 'subjects.*') ? 'active' : '' }}">
                        <p>Master Data <span class="nav-arrow">&#8250;</span></p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('view.departments')
                            <li class="nav-item">
                                <a href="{{ route('departments.index') }}" class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">
                                    <p>Jurusan</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.competencies')
                            <li class="nav-item">
                                <a href="{{ route('competencies.index') }}" class="nav-link {{ request()->routeIs('competencies.*') ? 'active' : '' }}">
                                    <p>Kompetensi Keahlian</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.education-levels')
                            <li class="nav-item">
                                <a href="{{ route('education-levels.index') }}" class="nav-link {{ request()->routeIs('education-levels.*') ? 'active' : '' }}">
                                    <p>Tingkat</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.classes')
                            <li class="nav-item">
                                <a href="{{ route('classes.index') }}" class="nav-link {{ request()->routeIs('classes.*') ? 'active' : '' }}">
                                    <p>Kelas/Rombel</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.classrooms')
                            <li class="nav-item">
                                <a href="{{ route('classrooms.index') }}" class="nav-link {{ request()->routeIs('classrooms.*') ? 'active' : '' }}">
                                    <p>Ruang</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.subjects')
                            <li class="nav-item">
                                <a href="{{ route('subjects.index') }}" class="nav-link {{ request()->routeIs('subjects.*') ? 'active' : '' }}">
                                    <p>Mata Pelajaran</p>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany

            @canany(['view.academic-years', 'view.semesters', 'view.curricula', 'view.curriculum-subjects', 'view.class-enrollments', 'view.homeroom-assignments', 'view.teacher-assignments'])
                <li class="nav-item {{ request()->routeIs('academic-years.*', 'semesters.*', 'curricula.*', 'curriculum-subjects.*', 'class-enrollments.*', 'homeroom-assignments.*', 'teacher-assignments.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('academic-years.*', 'semesters.*', 'curricula.*', 'curriculum-subjects.*', 'class-enrollments.*', 'homeroom-assignments.*', 'teacher-assignments.*') ? 'active' : '' }}">
                        <p>Akademik <span class="nav-arrow">&#8250;</span></p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('view.academic-years')
                            <li class="nav-item">
                                <a href="{{ route('academic-years.index') }}" class="nav-link {{ request()->routeIs('academic-years.*') ? 'active' : '' }}">
                                    <p>Tahun Ajaran</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.semesters')
                            <li class="nav-item">
                                <a href="{{ route('semesters.index') }}" class="nav-link {{ request()->routeIs('semesters.*') ? 'active' : '' }}">
                                    <p>Semester</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.curricula')
                            <li class="nav-item">
                                <a href="{{ route('curricula.index') }}" class="nav-link {{ request()->routeIs('curricula.*') ? 'active' : '' }}">
                                    <p>Kurikulum</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.curriculum-subjects')
                            <li class="nav-item">
                                <a href="{{ route('curriculum-subjects.index') }}" class="nav-link {{ request()->routeIs('curriculum-subjects.*') ? 'active' : '' }}">
                                    <p>Mapping Mata Pelajaran</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.class-enrollments')
                            <li class="nav-item">
                                <a href="{{ route('class-enrollments.index') }}" class="nav-link {{ request()->routeIs('class-enrollments.*') ? 'active' : '' }}">
                                    <p>Enrollment Siswa</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.homeroom-assignments')
                            <li class="nav-item">
                                <a href="{{ route('homeroom-assignments.index') }}" class="nav-link {{ request()->routeIs('homeroom-assignments.*') ? 'active' : '' }}">
                                    <p>Wali Kelas</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.teacher-assignments')
                            <li class="nav-item">
                                <a href="{{ route('teacher-assignments.index') }}" class="nav-link {{ request()->routeIs('teacher-assignments.*') ? 'active' : '' }}">
                                    <p>Penugasan Guru</p>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany

            @canany(['view.school-days', 'view.period-slots', 'view.teacher-availabilities', 'view.schedule-configs', 'view.schedules', 'view.schedule-occurrences'])
                <li class="nav-item {{ request()->routeIs('school-days.*', 'period-slots.*', 'teacher-availabilities.*', 'schedule-configs.*', 'schedule-versions.*', 'schedules.*', 'schedule-occurrences.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('school-days.*', 'period-slots.*', 'teacher-availabilities.*', 'schedule-configs.*', 'schedule-versions.*', 'schedules.*', 'schedule-occurrences.*') ? 'active' : '' }}">
                        <p>Penjadwalan <span class="nav-arrow">&#8250;</span></p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('view.school-days')
                            <li class="nav-item">
                                <a href="{{ route('school-days.index') }}" class="nav-link {{ request()->routeIs('school-days.*') ? 'active' : '' }}">
                                    <p>Konfigurasi Hari</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.period-slots')
                            <li class="nav-item">
                                <a href="{{ route('period-slots.index') }}" class="nav-link {{ request()->routeIs('period-slots.*') ? 'active' : '' }}">
                                    <p>Slot Jam Pelajaran</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.teacher-availabilities')
                            <li class="nav-item">
                                <a href="{{ route('teacher-availabilities.index') }}" class="nav-link {{ request()->routeIs('teacher-availabilities.*') ? 'active' : '' }}">
                                    <p>Ketersediaan Guru</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.schedules')
                            <li class="nav-item">
                                <a href="{{ route('schedules.index') }}" class="nav-link {{ request()->routeIs('schedules.index', 'schedules.create', 'schedules.edit') ? 'active' : '' }}">
                                    <p>Jadwal Mingguan</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.schedules')
                            <li class="nav-item">
                                <a href="{{ route('schedules.conflicts') }}" class="nav-link {{ request()->routeIs('schedules.conflicts') ? 'active' : '' }}">
                                    <p>Validasi Konflik</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.schedule-occurrences')
                            <li class="nav-item">
                                <a href="{{ route('schedule-occurrences.index') }}" class="nav-link {{ request()->routeIs('schedule-occurrences.*') ? 'active' : '' }}">
                                    <p>Sesi Aktual</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.schedule-configs')
                            <li class="nav-item">
                                <a href="{{ route('schedule-configs.index') }}" class="nav-link {{ request()->routeIs('schedule-configs.*', 'schedule-versions.*') ? 'active' : '' }}">
                                    <p>Versi dan Publikasi</p>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany

            @canany(['view.teacher-schedule', 'view.student-attendances'])
                <li class="nav-item {{ request()->routeIs('teacher-schedule.*', 'student-attendances.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('teacher-schedule.*', 'student-attendances.*') ? 'active' : '' }}">
                        <p>Absensi <span class="nav-arrow">&#8250;</span></p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('view.teacher-schedule')
                            <li class="nav-item">
                                <a href="{{ route('teacher-schedule.today') }}" class="nav-link {{ request()->routeIs('teacher-schedule.*') ? 'active' : '' }}">
                                    <p>Jadwal Hari Ini</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.student-attendances')
                            <li class="nav-item">
                                <a href="{{ route('student-attendances.index') }}" class="nav-link {{ request()->routeIs('student-attendances.*') ? 'active' : '' }}">
                                    <p>Input Absensi</p>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany

            @canany(['view.students', 'view.guardians'])
                <li class="nav-item {{ request()->routeIs('students.*', 'guardians.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('students.*', 'guardians.*') ? 'active' : '' }}">
                        <p>Kesiswaan <span class="nav-arrow">&#8250;</span></p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('view.students')
                            <li class="nav-item">
                                <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                                    <p>Siswa</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.guardians')
                            <li class="nav-item">
                                <a href="{{ route('guardians.index') }}" class="nav-link {{ request()->routeIs('guardians.*') ? 'active' : '' }}">
                                    <p>Wali</p>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany

            @can('view.teachers')
                <li class="nav-item {{ request()->routeIs('teachers.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}">
                        <p>Kepegawaian <span class="nav-arrow">&#8250;</span></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('teachers.index') }}" class="nav-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}">
                                <p>Guru</p>
                            </a>
                        </li>
                    </ul>
                </li>
            @endcan

            @can('view.users')
                <li class="nav-item {{ request()->routeIs('users.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <p>Pengguna <span class="nav-arrow">&#8250;</span></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}">
                                <p>Daftar Pengguna</p>
                            </a>
                        </li>
                    </ul>
                </li>
            @endcan

            @canany(['view.school-profile', 'view.home-page', 'view.roles', 'view.permissions'])
                <li class="nav-item {{ request()->routeIs('school-profile.*', 'home-page.*', 'home-quick-access-cards.*', 'home-programs.*', 'home-news.*', 'home-links.*', 'roles.*', 'permissions.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('school-profile.*', 'home-page.*', 'home-quick-access-cards.*', 'home-programs.*', 'home-news.*', 'home-links.*', 'roles.*', 'permissions.*') ? 'active' : '' }}">
                        <p>Pengaturan <span class="nav-arrow">&#8250;</span></p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('view.school-profile')
                            @if (Route::has('school-profile.show'))
                                <li class="nav-item">
                                    <a href="{{ route('school-profile.show') }}" class="nav-link {{ request()->routeIs('school-profile.*') ? 'active' : '' }}">
                                        <p>Profil Sekolah</p>
                                    </a>
                                </li>
                            @endif
                        @endcan
                        @can('view.home-page')
                            <li class="nav-item">
                                <a href="{{ route('home-page.edit') }}" class="nav-link {{ request()->routeIs('home-page.*') ? 'active' : '' }}">
                                    <p>Halaman Depan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('home-quick-access-cards.index') }}" class="nav-link {{ request()->routeIs('home-quick-access-cards.*') ? 'active' : '' }}">
                                    <p>Akses Cepat</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('home-programs.index') }}" class="nav-link {{ request()->routeIs('home-programs.*') ? 'active' : '' }}">
                                    <p>Program Keahlian</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('home-news.index') }}" class="nav-link {{ request()->routeIs('home-news.*') ? 'active' : '' }}">
                                    <p>Berita Depan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('home-links.index') }}" class="nav-link {{ request()->routeIs('home-links.*') ? 'active' : '' }}">
                                    <p>Tautan &amp; Sosial</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.roles')
                            <li class="nav-item">
                                <a href="{{ route('roles.index') }}" class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                                    <p>Role</p>
                                </a>
                            </li>
                        @endcan
                        @can('view.permissions')
                            <li class="nav-item">
                                <a href="{{ route('permissions.index') }}" class="nav-link {{ request()->routeIs('permissions.*') ? 'active' : '' }}">
                                    <p>Permission</p>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany
        @endauth
    </ul>
</nav>
