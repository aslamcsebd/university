export default function studentAttendance(listUrl) {
    let request;

    return {
        students: [],
        loaded: false,
        loading: false,
        loadedCourse: '',
        loadedDate: '',
        statuses: { present: 'text-green-600', absent: 'text-red-600', late: 'text-yellow-600', excused: 'text-blue-600' },
        async loadStudents() {
            const course = this.$el.querySelector('#attendanceForm input[name="session_course_id"]')?.value ?? '';
            const date = this.$refs.date.value;
            if (!course || !date) {
                window.AppAlert.warning('Select course and date.');
                return;
            }

            request?.abort();
            const activeRequest = new AbortController();
            request = activeRequest;
            this.loading = true;
            this.loaded = false;
            try {
                const url = new URL(listUrl, location.href);
                url.searchParams.set('session_course_id', course);
                url.searchParams.set('date', date);
                const response = await fetch(url, { headers: { Accept: 'application/json' }, signal: activeRequest.signal });
                if (!response.ok) throw new Error('Could not load students');
                const students = await response.json();
                if (activeRequest.signal.aborted) return;
                this.students = students;
                this.loadedCourse = course;
                this.loadedDate = date;
                this.loaded = true;
            } catch (error) {
                if (!activeRequest.signal.aborted) window.AppAlert.error('Could not load students. Please try again.');
            } finally {
                if (request === activeRequest) this.loading = false;
            }
        },
        markAll(status) {
            this.students.forEach(student => { student.status = status; });
        },
        destroy() {
            request?.abort();
        },
    };
}
